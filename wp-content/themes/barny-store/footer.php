<?php
/**
 * Theme footer.
 *
 * @package BarnyStore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
	<footer class="barny-footer">
		<div class="barny-container">
			<div class="barny-footer__grid">
				<div class="barny-footer__box">
					<h3>Barny Store</h3>
					<p>Демо-витрина для запуска интернет-магазина на WordPress и WooCommerce: стильная главная, готовые категории, товары и служебные страницы.</p>
				</div>
				<div class="barny-footer__box">
					<h3>Навигация</h3>
					<ul>
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Главная</a></li>
						<li><a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>">Магазин</a></li>
						<li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>">О магазине</a></li>
						<li><a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>">FAQ</a></li>
					</ul>
				</div>
				<div class="barny-footer__box">
					<h3>Контакты</h3>
					<ul>
						<li>Москва, Большая Дмитровка, 24</li>
						<li><a href="tel:+74951234567">+7 (495) 123-45-67</a></li>
						<li><a href="mailto:hello@barny.local">hello@barny.local</a></li>
					</ul>
				</div>
				<div class="barny-footer__box">
					<h3>Сервис</h3>
					<ul>
						<li><a href="<?php echo esc_url( home_url( '/delivery/' ) ); ?>">Доставка и оплата</a></li>
						<li><a href="<?php echo esc_url( home_url( '/cart/' ) ); ?>">Корзина</a></li>
						<li><a href="<?php echo esc_url( home_url( '/checkout/' ) ); ?>">Оформление заказа</a></li>
						<li><a href="<?php echo esc_url( home_url( '/my-account/' ) ); ?>">Личный кабинет</a></li>
					</ul>
				</div>
			</div>
			<div class="barny-footer__bottom">
				&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Barny Store. Сайт разворачивается локально через Docker и готов к кастомизации под реальный бренд.
			</div>
		</div>
	</footer>
</div>
<?php wp_footer(); ?>
</body>
</html>
