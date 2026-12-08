@php
    $strataKey = strtolower($strataView ?? 's3');
    $strataViewFile = in_array($strataKey, ['s1', 's2', 's3'], true) ? "sidang.{$strataKey}.tahap" : 'sidang.s3.tahap';
@endphp
@include($strataViewFile)