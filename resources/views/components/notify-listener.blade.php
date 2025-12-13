@props(['pushAssets' => true])

@if($pushAssets)
    @push('js_files')
        <script src="{{ asset('assets/js/plugins/bootstrap-notify/bootstrap-notify.min.js') }}"></script>
    @endpush
@endif

@push('js_after')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Helper function to trigger OneUI notification
            function notify(type, icon, message) {
                One.helpers('jq-notify', {
                    type: type, 
                    icon: icon, 
                    message: message,
                    align: 'right', 
                    from: 'top'
                });
            }

            @if(session('success'))
                notify('success', 'fa fa-check me-1', "{{ session('success') }}");
            @endif

            @if(session('error'))
                notify('danger', 'fa fa-times me-1', "{{ session('error') }}");
            @endif

            @if(session('warning'))
                notify('warning', 'fa fa-exclamation me-1', "{{ session('warning') }}");
            @endif

            @if(session('info'))
                notify('info', 'fa fa-info-circle me-1', "{{ session('info') }}");
            @endif
            
            @if(session('message'))
                notify('info', 'fa fa-info-circle me-1', "{{ session('message') }}");
            @endif
        });
    </script>
@endpush
