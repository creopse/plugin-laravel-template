<?php

namespace VendorName\PluginName\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $text
 */
class Note extends Model
{
    protected $table = 'plugin_name_notes';

    protected $fillable = ['text'];
}
