<?php
/**
 * Tells the owner about the separate Pro add-on, on this plugin's own page and nowhere else.
 *
 * Nothing in this plugin is limited or switched off by it. The cards marked "Pro" describe
 * features whose code is only in the add-on.
 *
 * @package TrustWebZoneStoreActions
 */

defined( 'ABSPATH' ) || exit;

/**
 * Upgrade.
 */
class TWZSA_Upgrade {

	const URL = 'https://trustwebzone.com/store-actions-pro/';

	/**
	 * Hooks.
	 */
	public static function init() {
		add_filter( 'plugin_action_links_' . plugin_basename( TWZSA_FILE ), array( __CLASS__, 'action_link' ), 20 );
	}

	/**
	 * Hidden as soon as the add-on is active.
	 *
	 * @return bool
	 */
	public static function show() {
		/**
		 * Filters whether the Pro add-on is mentioned.
		 *
		 * @param bool $show Default true.
		 */
		return (bool) apply_filters( 'twzsa_show_upgrade', true );
	}

	/**
	 * Address of the Go Pro tab.
	 *
	 * @return string
	 */
	private static function tab_url() {
		return admin_url( 'admin.php?page=twzsa-settings&tab=pro' );
	}

	/**
	 * Link on the Plugins screen.
	 *
	 * @param array $links Links.
	 * @return array
	 */
	public static function action_link( $links ) {
		if ( self::show() ) {
			$links['twzsa_pro'] = '<a href="' . esc_url( self::tab_url() ) . '" style="color:#a34a00;font-weight:600">' . esc_html__( 'Go Pro', 'trust-web-zone-store-actions-for-woocommerce' ) . '</a>';
		}
		return $links;
	}

	/**
	 * What the add-on brings.
	 *
	 * @return array Key => icon, title, text, ai (whether it is an action for the assistant).
	 */
	private static function features() {
		return array(
			'undo'      => array( 'undo', __( 'Undo AI changes', 'trust-web-zone-store-actions-for-woocommerce' ), __( 'Take back a price, sale, stock, coupon, tracking or duplicate order change with one click.', 'trust-web-zone-store-actions-for-woocommerce' ), false ),
			'email'     => array( 'email-alt', __( 'Approve by email', 'trust-web-zone-store-actions-for-woocommerce' ), __( 'Get an email when a request waits, and approve or reject it from your phone.', 'trust-web-zone-store-actions-for-woocommerce' ), false ),
			'forecast'  => array( 'chart-line', __( 'Stock forecast', 'trust-web-zone-store-actions-for-woocommerce' ), __( 'See which products run out next, on what day, and how many to order.', 'trust-web-zone-store-actions-for-woocommerce' ), false ),
			'summary'   => array( 'calendar-alt', __( 'Store summary email', 'trust-web-zone-store-actions-for-woocommerce' ), __( 'Sales, best sellers, stock to order and orders that wait too long, every day or every week.', 'trust-web-zone-store-actions-for-woocommerce' ), false ),
			'import'    => array( 'upload', __( 'Import tracking numbers', 'trust-web-zone-store-actions-for-woocommerce' ), __( 'Paste or upload a list from your carrier and add tracking to hundreds of orders at once.', 'trust-web-zone-store-actions-for-woocommerce' ), false ),
			'price'     => array( 'tag', __( 'Change a price', 'trust-web-zone-store-actions-for-woocommerce' ), __( 'The assistant can suggest a new price, never further from the old one than you allow.', 'trust-web-zone-store-actions-for-woocommerce' ), true ),
			'sale'      => array( 'megaphone', __( 'Start a sale', 'trust-web-zone-store-actions-for-woocommerce' ), __( 'A discount on a product that ends by itself on the day you agreed to.', 'trust-web-zone-store-actions-for-woocommerce' ), true ),
			'status'    => array( 'yes-alt', __( 'Complete orders and add notes', 'trust-web-zone-store-actions-for-woocommerce' ), __( 'Finish a processing order, put it on hold, or write a note for your team or the customer.', 'trust-web-zone-store-actions-for-woocommerce' ), true ),
			'questions' => array( 'format-chat', __( 'More reports to ask for', 'trust-web-zone-store-actions-for-woocommerce' ), __( 'Ask your assistant what runs out next, which orders wait too long and how this week compares.', 'trust-web-zone-store-actions-for-woocommerce' ), true ),
		);
	}

	/**
	 * Button in the page header.
	 *
	 * @param string $tab Open tab.
	 */
	public static function button( $tab ) {
		if ( self::show() && 'pro' !== $tab ) {
			echo '<a class="twzsa-upgrade" href="' . esc_url( self::tab_url() ) . '"><span class="dashicons dashicons-star-filled" aria-hidden="true"></span>' . esc_html__( 'Upgrade to Pro', 'trust-web-zone-store-actions-for-woocommerce' ) . '</a>';
		}
	}

	/**
	 * Cards for some of the features.
	 *
	 * @param array $features Features.
	 * @param bool  $link     Whether a card opens the Go Pro tab.
	 */
	private static function cards( $features, $link ) {
		echo '<div class="twzsa-procards">';
		foreach ( $features as $feature ) {
			$tag = $link ? 'a' : 'div';
			echo '<' . esc_html( $tag ) . ' class="twzsa-procard"' . ( $link ? ' href="' . esc_url( self::tab_url() ) . '"' : '' ) . '>';
			echo '<span class="twzsa-procard__head"><span class="twzsa-ico twzsa-ico--pro"><span class="dashicons dashicons-' . esc_attr( $feature[0] ) . '" aria-hidden="true"></span></span>';
			echo '<span class="twzsa-probadge"><span class="dashicons dashicons-lock" aria-hidden="true"></span>' . esc_html__( 'Pro', 'trust-web-zone-store-actions-for-woocommerce' ) . '</span></span>';
			echo '<strong>' . esc_html( $feature[1] ) . '</strong><span class="twzsa-procard__text">' . esc_html( $feature[2] ) . '</span></' . esc_html( $tag ) . '>';
		}
		echo '</div>';
	}

	/**
	 * Three features on the overview.
	 */
	public static function teaser() {
		if ( self::show() ) {
			self::cards( array_slice( self::features(), 0, 3 ), true );
		}
	}

	/**
	 * The further AI actions, under the ones this plugin has.
	 */
	public static function actions() {
		if ( ! self::show() ) {
			return;
		}
		echo '<h3 class="twzsa-prohead">' . esc_html__( 'More actions with the Pro add-on', 'trust-web-zone-store-actions-for-woocommerce' ) . '</h3>';
		self::cards(
			array_filter(
				self::features(),
				static function ( $feature ) {
					return $feature[3];
				}
			),
			true
		);
	}

	/**
	 * The Go Pro tab.
	 */
	public static function render() {
		?>
		<div class="twzsa-propage">
		<div class="twzsa-prohero">
			<div>
				<h2><?php esc_html_e( 'Store Actions Pro', 'trust-web-zone-store-actions-for-woocommerce' ); ?></h2>
				<p><?php esc_html_e( 'A separate add-on for stores that want more actions, an undo button, and a store that reports to them. Everything you use now stays free and works the same.', 'trust-web-zone-store-actions-for-woocommerce' ); ?></p>
			</div>
			<a class="twzsa-upgrade twzsa-upgrade--big" href="<?php echo esc_url( self::URL ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Get Pro at trustwebzone.com', 'trust-web-zone-store-actions-for-woocommerce' ); ?><span class="screen-reader-text"> <?php esc_html_e( '(opens in a new tab)', 'trust-web-zone-store-actions-for-woocommerce' ); ?></span></a>
		</div>
		<?php
		self::cards( self::features(), false );
		echo '</div>';
	}
}
