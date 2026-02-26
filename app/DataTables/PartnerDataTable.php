<?php

namespace App\DataTables;

use App\Models\Partner;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class PartnerDataTable extends DataTable
{
    /**
     * Build DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     * @return \Yajra\DataTables\EloquentDataTable
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        $tableName = (new Partner)->getTable();
        return (new EloquentDataTable($query))
        ->addIndexColumn()
        ->editColumn('image', function ($query){
            return '<img src="' . asset( 'storage/' . $query->image) . '" alt="' . $query->name . '" height="80" width="80">';
        })
        ->addColumn('action', function ($query) use ($tableName){
            $encryptedId = encrypt($query->id);
            $edit_url = route('admin.partners.edit', $query->id);
            return  '<div class="dropdown d-inline-block user-dropdown">
                        <button type="button" class="btn text-dark waves-effect" id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="d-xl-inline-block ms-1">
                                <div class="badge bg-info-subtle text-info font-size-12"><i class="ri-settings-2-line"></i></div>
                            </span>
                            <i class="mdi mdi-chevron-down d-xl-inline-block"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end">
                            <a class="dropdown-item" href="' .$edit_url. '">
                                <i class="mdi mdi-pencil-outline"></i> Edit
                            </a>
                            <a class="dropdown-item" href="javascript:void(0)" onclick="deleteData(\'id\', ' . $query->id . ', \'' . $tableName . '\')">
                                <i class="mdi mdi-trash-can-outline"></i> Delete
                            </a>
                        </div>
                    </div>';
        })
           ->addColumn('partnertype', function ($query) {
            $types = [
                1 => 'Festival Venue Partner',
                2 => 'Hospitality Partner',
                3 => 'Creative Partner',
                4 => 'Experience Partner',
                5 => 'Digital Partner',
                6 => 'Curtain Raiser Venue Partner',
            ];
            return $types[$query->partnertype] ?? 'Unknown';
        })
            ->addColumn('status', function ($query) use ($tableName){
                $isChecked = $query->status == 1 ? 'checked' : '';
                $newStatus = $query->status == 1 ? 0 : 1;
               return <<<HTML
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input theme-choice" type="checkbox" id="switch-{{$query->id}}" {{ $isChecked }} onchange="changeStatus('id',$query->id,'status',$newStatus,'$tableName')">
                        <label class="form-check-label" for="switch-{{$query->id}}"></label>
                    </div>
                HTML;
     
        })
            ->setRowId('id')
            ->rawColumns(['image','action','status']);
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\Partner $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(Partner $model): QueryBuilder
    {
        return $model->newQuery()->orderBy('id','asc');
    }

    /**
     * Optional method if you want to use html builder.
     *
     * @return \Yajra\DataTables\Html\Builder
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
                    ->setTableId('partner-table')
                    ->columns($this->getColumns())
                    ->minifiedAjax()
                    //->dom('Bfrtip')
                    ->orderBy(1)
                    ->selectStyleSingle()
                    ->buttons([
                        // Button::make('excel'),
                        // Button::make('csv'),
                        // Button::make('pdf'),
                        // Button::make('print'),
                        // Button::make('reset'),
                        // Button::make('reload')
                    ]);
    }

    /**
     * Get the dataTable columns definition.
     *
     * @return array
     */
    public function getColumns(): array
    {
        
        return [
            Column::make('#')->data('DT_RowIndex')->searchable(false)->orderable(false),
           
            Column::make('heading'),
            Column::make('subheading'),
            Column::make('partnertype')->title('Partner Type'),
            Column::make('image')->title('Image'),
            Column::make('status'),
            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->width(60)
                ->addClass('text-center'),
        ];
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename(): string
    {
        return 'Partner_' . date('YmdHis');
    }
}
