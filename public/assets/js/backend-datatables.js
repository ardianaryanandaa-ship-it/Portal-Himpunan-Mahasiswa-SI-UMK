function initializeAdminDataTables() {
    if (typeof DataTable !== 'function') {
        console.error('DataTables belum tersedia untuk tabel backend.');
        return;
    }

    document.querySelectorAll('table.js-admin-datatable').forEach(function (table) {
        if (typeof DataTable.isDataTable === 'function' && DataTable.isDataTable(table)) {
            return;
        }

        if (table.querySelector('tbody td[colspan]')) {
            return;
        }

        const nonSortableColumns = Array.from(table.querySelectorAll('thead th'))
            .map(function (header, index) {
                return header.classList.contains('no-sort') ? index : -1;
            })
            .filter(function (index) {
                return index !== -1;
            });

        const options = {
            language: {
                search: 'Cari di tabel:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                infoEmpty: 'Tidak ada data',
                infoFiltered: '(difilter dari _MAX_ data)',
                zeroRecords: 'Data tidak ditemukan',
                emptyTable: 'Belum ada data.',
                paginate: {
                    first: 'Pertama',
                    previous: 'Sebelumnya',
                    next: 'Berikutnya',
                    last: 'Terakhir'
                }
            },
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100],
            order: []
        };

        if (nonSortableColumns.length > 0) {
            options.columnDefs = [{
                orderable: false,
                searchable: false,
                targets: nonSortableColumns
            }];
        }

        const dataTable = new DataTable(table, options);
        initializeTableSelection(table, dataTable);
    });

    function initializeTableSelection(table, dataTable) {
        if (!table.dataset.selectionUrl) {
            return;
        }

        const card = table.closest('.card');
        const form = card && card.querySelector('[data-selection-form]');
        const selectAll = table.querySelector('[data-select-all]');
        const selectedInputs = form && form.querySelector('[data-selected-inputs]');
        const selectedCount = form && form.querySelector('[data-selected-count]');
        const deleteButton = form && form.querySelector('[data-submit-selection]');
        const clearButton = form && form.querySelector('[data-clear-selection]');

        if (!form || !selectAll || !selectedInputs || !selectedCount || !deleteButton || !clearButton) {
            console.error('Kontrol pilihan tabel tidak lengkap.');
            return;
        }

        const selectedIds = new Set();
        const filteredCheckboxes = function () {
            return dataTable.rows({ search: 'applied' }).nodes().toArray()
                .map(function (row) {
                    return row.querySelector('[data-row-select]');
                })
                .filter(Boolean);
        };

        const updateSelection = function () {
            dataTable.rows().nodes().toArray().forEach(function (row) {
                const checkbox = row.querySelector('[data-row-select]');
                if (checkbox) checkbox.checked = selectedIds.has(checkbox.value);
            });

            const matchingCheckboxes = filteredCheckboxes().filter(function (checkbox) {
                return !checkbox.disabled;
            });
            const selectedMatching = matchingCheckboxes.filter(function (checkbox) {
                return selectedIds.has(checkbox.value);
            }).length;

            selectAll.disabled = matchingCheckboxes.length === 0;
            selectAll.checked = matchingCheckboxes.length > 0 && selectedMatching === matchingCheckboxes.length;
            selectAll.indeterminate = selectedMatching > 0 && selectedMatching < matchingCheckboxes.length;
            form.hidden = selectedIds.size === 0;
            selectedCount.textContent = String(selectedIds.size);
            deleteButton.disabled = selectedIds.size === 0;

            selectedInputs.replaceChildren();
            selectedIds.forEach(function (id) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'ids[]';
                input.value = id;
                selectedInputs.appendChild(input);
            });
        };

        table.addEventListener('change', function (event) {
            const target = event.target instanceof Element ? event.target : null;
            const rowCheckbox = target && target.closest('[data-row-select]');

            if (rowCheckbox && !rowCheckbox.disabled) {
                if (rowCheckbox.checked) {
                    selectedIds.add(rowCheckbox.value);
                } else {
                    selectedIds.delete(rowCheckbox.value);
                }
                updateSelection();
                return;
            }

            if (target === selectAll) {
                filteredCheckboxes().forEach(function (checkbox) {
                    if (checkbox.disabled) return;
                    if (selectAll.checked) {
                        selectedIds.add(checkbox.value);
                    } else {
                        selectedIds.delete(checkbox.value);
                    }
                });
                updateSelection();
            }
        });

        clearButton.addEventListener('click', function () {
            selectedIds.clear();
            updateSelection();
        });

        dataTable.on('draw', updateSelection);
        updateSelection();
    }
}

document.addEventListener('DOMContentLoaded', initializeAdminDataTables);
document.addEventListener('admin:content-refreshed', initializeAdminDataTables);
