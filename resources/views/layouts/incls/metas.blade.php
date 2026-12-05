 <meta charset="utf-8">
 <meta http-equiv="X-UA-Compatible" content="IE=edge">
 <meta name="csrf-token" content="{{ csrf_token() }}">
 <meta name="generator" content="Mulan Technologies" />
 <meta name="viewport" content="width=device-width, initial-scale=1">
 <meta name="description"
     content="{{ $site['site']['description'] ?? null ?: 'LegiTrack follows every Bill before the ' . ($legislature['name'] ?? 'Parliament of Kenya') . '. It will facilitate efficient monitoring, updating, and reporting on the status of bills from sponsorship to final resolution' }}" />
 <meta name="keywords"
     content="Bill tracking Kenya, legislative tracking system, {{ $legislature['name'] ?? 'Parliament of Kenya' }} bill management, Kenya bill tracker, bill monitoring software, legislative process management, sponsored bills tracking, bill status update, bill resolution tracking, legislative management Kenya" />
 <meta property="og:locale" content="en_US" />
 <meta property="og:type" content="article" />
 <meta property="og:title" content="{{ ucwords($title) }} - Streamlining Bill Progress from Proposal to Passage" />
 <meta property="og:url" content="https://mulan.co.ke/legitrack" />
 <meta property="og:site_name" content="LegiTrack | Mulan Technologies" />
 <title>{{ $title }} | {{ $site['site']['title'] ?? null ?: 'Streamlining Bill Progress from Proposal to Passage' }}</title>
