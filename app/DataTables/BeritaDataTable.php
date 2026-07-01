<?php

namespace App\DataTables;

use App\Models\BeritaModel;
use App\Models\Beritum;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class BeritaDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('action', 'berita.action')
            ->addColumn("tanggal", function ($row) {
                $tanggal = Carbon::parse($row->created_at)->format('d-m-Y H:i');
                return $tanggal;
            })
            ->addColumn("aksi", function ($row) {
                $urlEdit = url('/admin/berita/edit') . "/" . $row->id;
                $urlHapus = url('/admin/berita/delete') . "/" . $row->id;
                return <<<HTML
                    <a class="btn btn-sm btn-info" href="$urlEdit">Edit</a>
                    <a class="btn btn-sm btn-danger" href="$urlHapus">Hapus</a>
                HTML;
            })
            ->rawColumns(['aksi'])
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(BeritaModel $model): QueryBuilder
    {
        return $model->newQuery();
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('berita-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            //->dom('Bfrtip')
            ->orderBy(1)
            ->selectStyleSingle()
            ->buttons([
                Button::make('excel'),
                Button::make('csv'),
                Button::make('pdf'),
                Button::make('print'),
                Button::make('reset'),
                Button::make('reload')
            ]);
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::make("slug"),
            Column::make("judul"),
            Column::computed('tanggal')->title("Tanggal Berita"),
            Column::computed('aksi'),

        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Berita_' . date('YmdHis');
    }
}
