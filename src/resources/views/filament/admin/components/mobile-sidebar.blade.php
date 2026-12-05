<script>
    (() => {
        if (window.innerWidth >= 1024) {
            return;
        }

        const tutupSidebar = () => window.Alpine?.store('sidebar')?.close();

        if (window.Alpine?.store('sidebar')) {
            tutupSidebar();
        } else {
            document.addEventListener('alpine:initialized', tutupSidebar, { once: true });
        }
    })();
</script>
