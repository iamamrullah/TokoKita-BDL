
<form action="{{ $action }}" method="GET" class="product-search">
    <input
        type="text"
        name="q"
        value="{{ request('q') }}"
        placeholder="{{ $placeholder }}"
    >

    <button type="submit" class="btn-secondary">
        Cari
    </button>
</form>
