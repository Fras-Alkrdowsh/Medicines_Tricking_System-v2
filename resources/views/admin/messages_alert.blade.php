
{{-- @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif --}}
    @if (session()->has('add'))
        <script>
            window.onload = function() {
                notif({
                    msg: "{{ trans('admin/messages.add_success') }}",
                    type: "success"
                });
            }

        </script>
    @endif

    @if (session()->has('edit'))
        <script>
            window.onload = function() {
                notif({
                    msg: "{{ trans('admin/messages.edit_success') }}",
                    type: "success"
                });
            }

        </script>
    @endif

    @if (session()->has('delete'))
        <script>
            window.onload = function() {
                notif({
                    msg: "{{ trans('admin/messages.delete_success') }}",
                    type: "success"
                });
            }

        </script>
    @endif
    @if (session()->has('register'))
    <script>
        window.onload = function() {
            notif({
                msg: "{{ trans('admin/messages.register_success') }}",
                type: "success"
            });
        }

    </script>
@endif
@if (session()->has('welcome'))
<script>
    window.onload = function() {
        notif({
            msg: "{{ trans('admin/messages.welcome_back') }}",
            type: "success"
        });
    }

</script>
@endif