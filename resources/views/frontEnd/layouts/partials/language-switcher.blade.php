<li class="language-switcher">
    <div class="lang-switch">
        <a href="{{ route('language.switch', 'en') }}" class="lang-btn {{ app()->getLocale() == 'en' ? 'active' : '' }}" title="English">
            EN
        </a>
        <span class="lang-separator">|</span>
        <a href="{{ route('language.switch', 'bn') }}" class="lang-btn {{ app()->getLocale() == 'bn' ? 'active' : '' }}" title="বাংলা">
            বাংলা
        </a>
    </div>
</li>

<style>
.language-switcher {
    margin: 0;
    padding: 0;
}
.lang-switch {
    display: flex;
    align-items: center;
    gap: 5px;
}
.lang-btn {
    display: inline-block;
    padding: 6px 12px;
    text-decoration: none;
    color: #666;
    font-size: 14px;
    font-weight: 500;
    border-radius: 4px;
    transition: all 0.2s ease;
}
.lang-btn:hover {
    color: #dc3545;
    background-color: #f5f5f5;
}
.lang-btn.active {
    color: #dc3545;
    font-weight: 600;
    background-color: #fff5f5;
}
.lang-separator {
    color: #ddd;
    font-size: 14px;
}
</style>
