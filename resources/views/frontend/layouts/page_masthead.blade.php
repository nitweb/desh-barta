<div class="np-mast">
    <nav class="np-crumb" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a> <span>›</span> <span>{{ $crumb }}</span>
    </nav>
    <div class="np-mast-row">
        <div>
            <p class="np-label">{{ $label }}</p>
            <h1>{{ $heading }}</h1>
        </div>
        <p class="np-date"><span data-date-en></span><br><span class="font-bn" data-date-bn></span></p>
    </div>
</div>
