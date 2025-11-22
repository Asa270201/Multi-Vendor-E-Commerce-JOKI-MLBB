<?php

namespace App\Enums;

enum PermissionsEnum :string
{
    case ApproveWorkers = 'ApproveWorkers';
    case ApproveVendors = 'ApproveVendors';
    case SellProducts = 'SellProducts';
    case BuyProducts = 'BuyProducts';
    case TakeJobs = 'TakeJobs';
}
