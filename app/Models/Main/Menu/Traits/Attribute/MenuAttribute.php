<?php

namespace App\Models\Main\Menu\Traits\Attribute;

/**
 * Class MenuAttribute.
 */
trait MenuAttribute
{
    /**
     * @return bool
     */
    public function isActive()
    {
        return $this->status == 1;
    }

    /*************************************
    * Setters
    *************************************/

    /**
     * @param int    $value
     *
     * @return void
     */
    public function setCreatedByAttribute($value)
    {
        if ($value <= 0) {
            $this->attributes['created_by'] = request()->user()->getKey();
        } else {
            $this->attributes['created_by'] = intval($value);
        }
    }

    /**
     * @param int    $value
     *
     * @return void
     */
    public function setUpdatedByAttribute($value)
    {
        if ($value <= 0) {
            $this->attributes['updated_by'] = null;
        } else {
            $this->attributes['updated_by'] = intval($value);
        }
    }

    /*************************************
    * Getters
    *************************************/

    /**
     * @return string
     */
    //public function getNameLinkAttribute()
    //{
    //    return '<a href="'.route('admin.wiss.mapping-menu.show', $this).'" class="">'.$this->name.'</a> ';
    //}

    /**
     * @return string
     */
    public function getStatusLabelAttribute()
    {
        if ($this->status == 0) {
            return '<label class="label label-inverse">'.trans('labels.general.disabled').'</label>';
        } elseif ($this->status == 1) {
            return '<label class="label label-success">'.trans('labels.general.enabled').'</label>';
        } else {
            return '-';
        }
    }

    /**
     * @return string
     */
    public function getStatusLinkAttribute()
    {
        if ($this->status == 0) {
            return '<a href="'.route('admin.wiss.mapping-menu.publish', $this).'" data-id="publish-link"
            id="publish-link" ><label class="label label-inverse" style="cursor:pointer">'.trans('labels.general.disabled').'</label></a> ';
        } elseif ($this->status == 1) {
            return '<a href="'.route('admin.wiss.mapping-menu.unpublish', $this).'" data-id="unpublish-link"
            id="unpublish-link" ><label class="label label-success" style="cursor:pointer">'.trans('labels.general.enabled').'</label></a> ';
        } else {
            return '-';
        }
    }

    /**
     * @return string
     */
    public function getCreatedAtLabelAttribute()
    {
        if ($this->created_at != null) {
            return $this->created_at->format('d M Y H:i:s');
        } else {
            return '-';
        }
    }

    /**
     * @return string
     */
    public function getUpdatedAtLabelAttribute()
    {
        if ($this->updated_at != null) {
            return $this->updated_at->format('d M Y H:i:s');
        } else {
            return '-';
        }
    }

    /**
     * @return string
     */
    public function getCreatedByLabelAttribute()
    {
        if ($this->created_by != null) {
            return $this->creator->name;
        } else {
            return '-';
        }
    }

    /**
     * @return string
     */
    public function getUpdatedByLabelAttribute()
    {
        if ($this->updated_by != null) {
            return $this->updater->name;
        } else {
            return '-';
        }
    }

    /**
     * @return string
     */
    public function getShowButtonAttribute()
    {
        return '<a href="'.route('admin.wiss.mapping-menu.show', $this).'" class="btn btn-info" data-id="'.$this->getKey().'" class="text-success" id="show-link"><i class="fas fa-eye"></i></a> ';
    }

    /**
     * @return string
     */
    public function getPrintButtonAttribute()
    {
        return '<a href="'.route('admin.wiss.mapping-menu.print', $this).'" data-id="'.$this->getKey().'" class="dropdown-item text-success"
        id="print-link">'.trans('buttons.general.crud.print').'</a> ';
    }

    /**
     * @return string
     */
    public function getEditButtonAttribute()
    {
        return '<a href="'.route('admin.wiss.mapping-menu.edit', $this).'"  data-id="'.$this->getKey().'"
        id="edit-link" class="btn btn-primary"><i class="fas fa-edit"></i></a> ';
    }

    /**
     * @return string
     */
    public function getDeleteButtonAttribute()
    {
        return '<a href="'.route('admin.wiss.mapping-menu.destroy', $this).'" data-method="delete"              data-id="delete-link" id="delete-link" class="dropdown-item text-danger">'.trans('buttons.general.crud.delete').'</a>';
    }

    /**
     * @return string
     */
    public function getActionButtonsAttribute()
    {
        $return = '<div class="btn-group" role="group" aria-label="User Actions">';

        if (request()->user()->can('manage mapping-menu|show mapping-menu')) {
            $return .= $this->show_button;
        }

        if (request()->user()->can('manage mapping-menu|edit mapping-menu')) {
            $return .= $this->edit_button;
        }

        $return .= '<div class="btn-group btn-group-sm" role="group">
            <button id="userActions" type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                &hellip;
            </button>

            <div class="dropdown-menu" aria-labelledby="userActions" style="">';

        if (request()->user()->can('manage mapping-menu|show mapping-menu')) {
            $return .= $this->print_button;
        }

        if (request()->user()->can('manage mapping-menu|delete mapping-menu')) {
            $return .= '<li>'.$this->delete_button.'</li>';
        }

        $return .= '</div>
        </div>';

        return $return;
    }
}
