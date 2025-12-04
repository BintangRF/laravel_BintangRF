class DataTable {
    constructor(tableId, data, columns, editRoute, deleteRoute) {
        this.tableId = tableId;
        this.allData = data;
        this.columns = columns;
        this.editRoute = editRoute;
        this.deleteRoute = deleteRoute;
        this.init();
    }

    init() {
        this.renderTable(this.allData);
        this.bindFilter();
        this.bindEditDelete();
    }

    renderTable(data) {
        let tbody = "";
        data.forEach((p) => {
            tbody += `<tr id="row-${p.id}">`;
            this.columns.forEach((col) => {
                let val =
                    p[col.key] ??
                    (p[col.key] && p[col.key].nama ? p[col.key].nama : "");
                tbody += `<td>${val}</td>`;
            });
            tbody += `<td>
                <button class="btn btn-warning btn-edit" data-id="${p.id}">Edit</button>
                <button class="btn btn-danger btn-delete" data-id="${p.id}">Hapus</button>
            </td></tr>`;
        });
        $(`#${this.tableId} tbody`).html(tbody);
        this.bindEditDelete();
    }

    bindFilter() {
        $(`#${this.tableId} .filter`).on("input change", () => {
            let filtered = this.allData.filter((p) => {
                return $(`#${this.tableId} .filter`)
                    .toArray()
                    .every((input) => {
                        let col = $(input).data("column");
                        let val = $(input).val().toLowerCase();
                        if (!val) return true;
                        let cell =
                            p[col] ??
                            (p[col] && p[col].nama ? p[col].nama : "");
                        return cell.toString().toLowerCase().includes(val);
                    });
            });
            this.renderTable(filtered);
        });
    }

    bindEditDelete() {
        // Edit
        $(`#${this.tableId} .btn-edit`)
            .off("click")
            .on("click", (e) => {
                let id = $(e.currentTarget).data("id");
                let row = this.allData.find((p) => p.id == id);
                if (window.onEditRow) window.onEditRow(id, row);
            });

        // Delete
        $(`#${this.tableId} .btn-delete`)
            .off("click")
            .on("click", (e) => {
                if (!confirm("Yakin ingin menghapus?")) return;
                let id = $(e.currentTarget).data("id");
                $.ajax({
                    url: this.deleteRoute.replace(":id", id),
                    type: "DELETE",
                    data: {
                        _token: $('meta[name="csrf-token"]').attr("content"),
                    },
                    success: (res) => {
                        if (res.success) {
                            this.allData = this.allData.filter(
                                (p) => p.id != id
                            );
                            this.renderTable(this.allData);
                        }
                    },
                });
            });
    }
}
