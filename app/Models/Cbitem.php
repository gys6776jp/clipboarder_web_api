<?php

/**
 * ---------------------------------------------------------------------------
 * File: Cbitem.php
 * Description: Eloquent model for clipboard items. Supports soft deletes and
 *              defines fillable fields for mass assignment.
 * Author: gysnet
 * Created: 2025-05-10
 * Copyright: (c) 2025 gysnet All rights reserved.
 * ---------------------------------------------------------------------------
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cbitem extends Model
{
    use SoftDeletes;

    protected $table = 'cbitems';

    protected $fillable = [
        'user_id', 'cb_text', 'use_count', 'disp_order',
    ];
}
