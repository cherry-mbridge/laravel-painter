@if (session('alert.success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="ti ti-check"></i>
    {{ session('alert.success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if (session('alert.info'))
<div class="alert alert-info alert-dismissible fade show" role="alert">
    <div class="alert-icon">
        <i class="ti ti-info-circle"></i>
    </div>
    {{ session('alert.info') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if (session('alert.warning'))
<div class="alert alert-warning alert-dismissible fade show" role="alert">
    <div class="alert-icon">
        <i class="ti ti-alert-triangle"></i>
    </div>
    {{ session('alert.warning') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if (session('alert.error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <div class="alert-icon">
        <i class="ti ti-exclamation-circle"></i>
    </div>
    {{ session('alert.error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif