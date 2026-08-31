{{-- Global CINEVERSE scrollbar — include inside <head> --}}
<style>
    ::-webkit-scrollbar {
        width: 10px;
        height: 10px;
    }

    ::-webkit-scrollbar-track {
        background: #0a0a0a;
    }

    ::-webkit-scrollbar-thumb {
        background: #2e2e2e;
        border-radius: 12px;
        border: 2px solid #0a0a0a;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: var(--red, #e50914);
    }

    ::-webkit-scrollbar-corner {
        background: #0a0a0a;
    }

    ::-webkit-scrollbar-thumb:active {
        background: var(--red-dark, #b20710);
    }

    html {
        scrollbar-width: thin;
        scrollbar-color: #3a3a3a #0a0a0a;
        scrollbar-gutter: stable;
    }
</style>