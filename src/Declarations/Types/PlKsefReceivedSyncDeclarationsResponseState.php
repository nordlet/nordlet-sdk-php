<?php

namespace Nordlet\Declarations\Types;

enum PlKsefReceivedSyncDeclarationsResponseState: string
{
    case Started = "started";
    case Pending = "pending";
    case Done = "done";
}
