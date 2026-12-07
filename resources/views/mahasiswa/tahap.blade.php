@php
    $strataKey = strtolower($strataView ?? 's3');
    $strataViewFile = in_array($strataKey, ['s1', 's2', 's3'], true) ? "mahasiswa.tahap.{$strataKey}" : 'mahasiswa.tahap.s3';
@endphp
@include($strataViewFile)