<li class="nav-item d-none d-sm-block">
    <a class="nav-link px-0 notification-indicator notification-indicator-warning notification-indicator-fill fa-icon-wait"
        href="{{ route('shop.cart') }}">
        <span class="fas fa-shopping-cart" data-fa-transform="shrink-7" style="font-size: 33px;"></span>
        <span class="notification-indicator-number">{{ $cartCount }}</span>
    </a>
</li>