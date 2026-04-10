#!/usr/bin/env python3
"""Forward unread emails from IMAP mailbox to Telegram chat."""

from __future__ import annotations

import email
import imaplib
import logging
import os
import time
from dataclasses import dataclass
from email.header import decode_header
from email.message import Message
from typing import Iterable

import requests


def _get_env(name: str, default: str | None = None, required: bool = False) -> str:
    value = os.getenv(name, default)
    if required and not value:
        raise ValueError(f"Environment variable {name} is required")
    if value is None:
        raise ValueError(f"Environment variable {name} has no value")
    return value


def _parse_bool(value: str) -> bool:
    return value.strip().lower() in {"1", "true", "yes", "y", "on"}


def _decode_mime_header(value: str | None) -> str:
    if not value:
        return "(no value)"
    parts: list[str] = []
    for chunk, encoding in decode_header(value):
        if isinstance(chunk, bytes):
            try:
                parts.append(chunk.decode(encoding or "utf-8", errors="replace"))
            except LookupError:
                parts.append(chunk.decode("utf-8", errors="replace"))
        else:
            parts.append(chunk)
    return "".join(parts).strip() or "(empty)"


def _iter_text_payloads(msg: Message) -> Iterable[str]:
    if msg.is_multipart():
        for part in msg.walk():
            content_type = part.get_content_type()
            if content_type != "text/plain":
                continue
            if part.get_content_disposition() == "attachment":
                continue
            payload = part.get_payload(decode=True)
            if payload is None:
                continue
            charset = part.get_content_charset() or "utf-8"
            try:
                yield payload.decode(charset, errors="replace")
            except LookupError:
                yield payload.decode("utf-8", errors="replace")
    else:
        payload = msg.get_payload(decode=True)
        if payload is not None:
            charset = msg.get_content_charset() or "utf-8"
            try:
                yield payload.decode(charset, errors="replace")
            except LookupError:
                yield payload.decode("utf-8", errors="replace")


def _build_preview(msg: Message, limit: int = 400) -> str:
    body = "\n".join(_iter_text_payloads(msg)).strip()
    if not body:
        return "(empty body)"
    compact = " ".join(body.split())
    if len(compact) <= limit:
        return compact
    return f"{compact[: limit - 3]}..."


@dataclass(frozen=True)
class Config:
    imap_host: str
    imap_port: int
    imap_user: str
    imap_password: str
    imap_folder: str
    telegram_bot_token: str
    telegram_chat_id: str
    poll_interval_seconds: int
    mark_as_seen: bool
    run_once: bool

    @staticmethod
    def from_env() -> "Config":
        return Config(
            imap_host=_get_env("IMAP_HOST", required=True),
            imap_port=int(_get_env("IMAP_PORT", "993")),
            imap_user=_get_env("IMAP_USER", required=True),
            imap_password=_get_env("IMAP_PASSWORD", required=True),
            imap_folder=_get_env("IMAP_FOLDER", "INBOX"),
            telegram_bot_token=_get_env("TELEGRAM_BOT_TOKEN", required=True),
            telegram_chat_id=_get_env("TELEGRAM_CHAT_ID", required=True),
            poll_interval_seconds=int(_get_env("POLL_INTERVAL_SECONDS", "60")),
            mark_as_seen=_parse_bool(_get_env("MARK_AS_SEEN", "true")),
            run_once=_parse_bool(_get_env("RUN_ONCE", "false")),
        )


class EmailToTelegramBot:
    def __init__(self, config: Config) -> None:
        self.config = config

    def run(self) -> None:
        logging.info("Starting email to Telegram bot")
        while True:
            try:
                sent_count = self._process_unread_messages()
                logging.info("Cycle completed. Sent: %s", sent_count)
            except Exception:
                logging.exception("Cycle failed")

            if self.config.run_once:
                return
            time.sleep(self.config.poll_interval_seconds)

    def _process_unread_messages(self) -> int:
        with imaplib.IMAP4_SSL(self.config.imap_host, self.config.imap_port) as client:
            client.login(self.config.imap_user, self.config.imap_password)
            status, _ = client.select(self.config.imap_folder)
            if status != "OK":
                raise RuntimeError(f"Cannot select folder {self.config.imap_folder}")

            status, response = client.search(None, "UNSEEN")
            if status != "OK":
                raise RuntimeError("Cannot search unread messages")

            message_ids = response[0].split()
            if not message_ids:
                return 0

            sent_count = 0
            for message_id in message_ids:
                status, data = client.fetch(message_id, "(RFC822)")
                if status != "OK" or not data or data[0] is None:
                    logging.warning("Cannot fetch message %s", message_id.decode())
                    continue

                raw_email = data[0][1]
                msg = email.message_from_bytes(raw_email)
                text = self._format_message(msg)
                self._send_to_telegram(text)
                sent_count += 1

                if self.config.mark_as_seen:
                    client.store(message_id, "+FLAGS", "\\Seen")
            return sent_count

    def _format_message(self, msg: Message) -> str:
        sender = _decode_mime_header(msg.get("From"))
        subject = _decode_mime_header(msg.get("Subject"))
        date = _decode_mime_header(msg.get("Date"))
        preview = _build_preview(msg)
        return (
            "📩 Новое непрочитанное письмо\n"
            f"От: {sender}\n"
            f"Тема: {subject}\n"
            f"Дата: {date}\n\n"
            f"Текст: {preview}"
        )

    def _send_to_telegram(self, text: str) -> None:
        url = f"https://api.telegram.org/bot{self.config.telegram_bot_token}/sendMessage"
        response = requests.post(
            url,
            json={
                "chat_id": self.config.telegram_chat_id,
                "text": text,
            },
            timeout=20,
        )
        response.raise_for_status()


def main() -> None:
    logging.basicConfig(
        level=os.getenv("LOG_LEVEL", "INFO").upper(),
        format="%(asctime)s %(levelname)s %(message)s",
    )
    config = Config.from_env()
    EmailToTelegramBot(config).run()


if __name__ == "__main__":
    main()
