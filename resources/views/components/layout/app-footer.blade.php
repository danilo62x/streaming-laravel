<footer class="border-t border-themed px-4 py-5 md:px-6 2xl:px-10" x-data>
    <div class="flex flex-col items-center justify-between gap-2 text-sm text-muted sm:flex-row">
        <p>© {{ date('Y') }} <span x-text="$t('brand')"></span>. <span x-text="$t('footer.rights')"></span></p>
        <div class="flex items-center gap-4">
            <a href="#" class="transition hover:text-body" x-text="$t('footer.terms')"></a>
            <a href="#" class="transition hover:text-body" x-text="$t('footer.privacy')"></a>
            <a href="#" class="transition hover:text-body" x-text="$t('footer.help')"></a>
        </div>
    </div>
</footer>
