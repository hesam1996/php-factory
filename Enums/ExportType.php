<?php

namespace Enums;

enum ExportType: string
{
    case TXT = 'txt';
    case PDF = 'pdf';
    case WORD = 'word';
    case IMAGE = 'image';
}