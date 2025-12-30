@assets
<script>
    function setDate(startDate, endDate) {
        @this.set('start_date', startDate);
        @this.set('end_date', endDate);
    }

    function selectAll(livewire) {
        if ($('#SelectAll').is(':checked')) {
            const models = [];
            $('table .CheckedItem').prop("checked", true);
            $('table .CheckedItem').each(function(i) {
                models.push(this.value);
            });
            @this.set('models', models);
        } else {
            $('table .CheckedItem').prop("checked", false);
            @this.set('models', []);
        }
    }
</script>
@endassets
