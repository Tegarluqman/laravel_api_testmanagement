<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-100">

<div class="min-h-screen">
    @include('layouts.navigation')

    <main class="py-6">
        {{ $slot }}
    </main>
</div>
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('inlineEdit', (initial, url) => ({
        editing: false,
        value: initial,

        edit() {
            this.editing = true
            this.$nextTick(() => {
                this.$el.querySelector('input').focus()
            })
        },

        save() {
            if (!this.editing) return
            this.editing = false

            fetch(url, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ name: this.value })
            })
        }
    }))
})
</script>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

</body>
</html>
