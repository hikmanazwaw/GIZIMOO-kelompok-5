<?php

namespace App;

enum UserRole: string
{
    case Admin = 'admin';
    case Kader = 'kader';
    case Keluarga = 'keluarga';
    case Bidan = 'bidan';
}
