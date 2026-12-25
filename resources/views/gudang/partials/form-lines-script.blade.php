@push('scripts')
<script>
function gudangLines(defaultRows = 1) {
    return {
        rows: [],
        initFromBahan(bahans) {
            if (this.rows.length) return;
            for (let i = 0; i < defaultRows; i++) {
                this.addRow(bahans);
            }
        },
        addRow(bahans) {
            this.rows.push({
                id_bahan: bahans?.[0]?.id_bahan || '',
                qty_diminta: 1,
                qty: 1,
                harga_satuan: 0,
                qty_fisik: 0,
                qty_sistem: 0,
                id_menu: '',
            });
        },
        removeRow(i) {
            this.rows.splice(i, 1);
        },
    };
}
</script>
@endpush
