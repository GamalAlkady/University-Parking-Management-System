<?php

unset($_SESSION);
session_destroy();
redirect('login');
die();