@php
    $flashSuccess = session('success');
    $flashError = session('error') ?? ($errors->any() && ! session('error') ? $errors->first() : null);
    $flashWarning = session('warning');
    $flashInfo = session('info');
    $hasFlash = $flashSuccess || $flashError || $flashWarning || $flashInfo;
@endphp

@if ($errors->any() && $errors->count() > 1 && ! session('error'))
    <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
        <ul class="list-inside list-disc space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if ($hasFlash)
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof Swal === 'undefined') {
                return;
            }

            const toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 4500,
                timerProgressBar: true,
                didOpen: (el) => {
                    el.addEventListener('mouseenter', Swal.stopTimer);
                    el.addEventListener('mouseleave', Swal.resumeTimer);
                },
            });

            @if ($flashSuccess)
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: @json($flashSuccess),
                confirmButtonText: 'OK',
                confirmButtonColor: '#1565c0',
                timer: 4000,
                timerProgressBar: true,
            });
            @endif

            @if ($flashError)
            toast.fire({
                icon: 'error',
                title: @json($flashError),
            });
            @endif

            @if ($flashWarning)
            toast.fire({
                icon: 'warning',
                title: @json($flashWarning),
            });
            @endif

            @if ($flashInfo)
            toast.fire({
                icon: 'info',
                title: @json($flashInfo),
            });
            @endif
        });
    </script>
@endif
