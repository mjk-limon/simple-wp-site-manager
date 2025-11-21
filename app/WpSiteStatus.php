<?php

namespace App;

enum WpSiteStatus: int
{
    case DEPLOYING = 0;

    case RUNNING = 1;

    case STOPPED = 2;

    case FAILED = 3;
}
