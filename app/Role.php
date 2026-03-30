<?php

namespace App;
enum Role: string
{
    case ADMIN = 'ADMIN';
    case GESTOR = 'GESTOR';
    case DESENVOLUPADOR = 'DESENVOLUPADOR';
    case CLIENT = 'CLIENT';
}
