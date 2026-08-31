{{-- Fire one SweetAlert toast from flash messages (place before </body>).
     Pass $toastErrors = true to also toast the current validation errors (use when
     the page will no longer render its own error box). --}}
@php
    $cineFlash = null;
    $cineFlashType = 'success';
    foreach (['success', 'delete', 'update', 'status'] as $cineKey) {
        if (session($cineKey)) {
            $cineFlash = session($cineKey);
            break;
        }
    }
    if ($cineFlash === null && session('error')) {
        $cineFlash = session('error');
        $cineFlashType = 'error';
    }
    $cineToastErrors = ($toastErrors ?? false) || trim((string) $__env->yieldContent('toastErrors')) !== '';
@endphp

@if($cineFlash)
<script>
    (function () {
        cineToast({!! json_encode($cineFlash) !!}, {!! json_encode($cineFlashType) !!});
    })();
</script>
@elseif($cineToastErrors && $errors->any())
<script>
    (function () {
        cineToast({!! json_encode($errors->first()) !!}, 'error');
    })();
</script>
@endif