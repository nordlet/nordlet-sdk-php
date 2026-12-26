<?php

namespace Nordlet\Account\Types;

enum FeedbackSubmitAccountRequestSource: string
{
    case Mcp = "mcp";
    case Api = "api";
    case App = "app";
}
