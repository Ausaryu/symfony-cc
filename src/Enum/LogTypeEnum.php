<?php

namespace App\Enum;

enum LogTypeEnum : string
{
    case Created = 'created';
    case Updated = 'updated';
    case Deleted = 'deleted';
}
