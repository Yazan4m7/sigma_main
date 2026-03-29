@extends('layouts.app' ,[ 'pageSlug' => $dashboardName])

@section('content')

    <link rel="stylesheet" href="{{asset('assets/css/jquery.imagesloader.css')}}"/>
    <style>

        .DeliDateHeaderOnDeskTtop {
            display: block;
        }
        .DeliDateHeaderOnMob {
            display: none;
        }

        .rowContainerCustom {
            padding: 0 !important;

        }

        .container-fluid {
            padding-left: 0px !important;
        }

        .tab-content > * {
            width: 100% !important;
            min-width: 100% !important;
        }
        .innerTab > .nav-link{
            padding-left:40px;
            padding-right:40px;
        }

        .innerTab {
         text-align: center;
        }

        .outerTab {
            background: rgba(193, 193, 193, 0.09);
            text-align: center;
            width: 100%;
        }

        .card-body {
            padding: 0 !important;
        }

        .outerTabText {
            text-align: left;
        }

        .tab-content {
            /* background-color: white;*/
        }

        .stuffContainer, .p-4 {
            padding: 0px !important;

        }

        .stuffContainer {
            margin-left: -25px;

        }

        .row {
            margin-right: 0px !important;
            margin-left: 0px !important;
        }

        .nav-tabs {
            border-bottom: 0px solid !important;
        }

        .widthSetter {
            margin-left: 15px;
        }

        .tab-pane {
            padding: 10px;
        }
        #tabs .nav-tabs .nav-item.show .nav-link, .nav-tabs .nav-link.active {
            color: #2b7b7d !important;
            background-color: transparent;
            border-color: transparent transparent #2b7b7d !important;
            border-bottom: 4px solid !important;

            font-weight: bold;
        }
        .outerTab > .nav-link.active{



        }

        @media (min-width: 901px) {
            .widthSetter {
                width: 750px;
            }
            .DeliDateHeaderOnDesktop {
                display: none !important;
            }
            .DeliDateHeaderOnMob {
                display: block !important;
            }
        }
    </style>


    @php
        $color= "#212529";
        $permissions = Cache::get('user'.Auth()->user()->id);
    @endphp
    {{--<div class="container" style="text-align:right">--}}


        {{--<div class="row">--}}
            {{--<div class="col-md-4 col-sm-5  col-s-5 col-xs-6"></div>--}}
            {{--<div class="col-md-4 col-sm-5  col-s-5 col-xs-6">--}}

                {{--<canvas id="barsChart" height="300"></canvas>--}}

            {{--</div>--}}
            {{--<div class="col-md-4 col-sm-5  col-s-5 col-xs-6">--}}

                {{--<canvas id="doughnutChart"></canvas>--}}

            {{--</div>--}}
        {{--</div>--}}
    {{--</div>--}}

    <div class="row">
        <div class="col-lg-12 col-sm-12" style="padding-left:0px">

            <div class="tab-7 m-b-30">
                <ul class="nav flex-column" style="min-width: 200px;height:100%;">
                    <li class="nav-item outerTab" style="width:100%;height:100%;  margin-top: 80px;">
                        <a class="nav-link {{isset($_COOKIE['activeOuterTab']) && $_COOKIE['activeOuterTab'] == "#design" ? ' active show ' : '' }}"
                           onclick="tabChanged(this,0)" href="#design" data-toggle="tab" aria-expanded="false"
                           style="width:100%;height:50px;">

                            <div style="width:40%;float:left;">Designing</div>
                            <div style="width:40%;float:right;">
                                <span class="badge bg-info m-1 waitingBadge">{{count($wDesign)}} </span>
                                <span class="badge bg-info m-1 activeBadge">{{count($aDesign)}}</span>
                            </div>
                        </a>
                    </li>
                    <li class="nav-item outerTab" style="width:100%;height:100%;">
                        <a class="nav-link {{isset($_COOKIE['activeOuterTab']) && $_COOKIE['activeOuterTab'] == "#printing" ? ' active show ' : '' }}"
                           onclick="tabChanged(this,2)" href="#printing" data-toggle="tab" aria-expanded="false"
                           style="width:100%;height:50px;">

                            <div class="outerTabText" style="width:49%;float:left;">3D Printing</div>
                            <div style="width:40%;float:right;">
                                <span class="badge bg-info m-1 waitingBadge">{{count($wPrinting)}} </span>
                                <span class="badge bg-info m-1 activeBadge">{{count($aPrinting)}}</span>
                            </div>
                        </a>
                    </li>
                    <li class="nav-item outerTab" style="width:100%;height:100%;">
                        <a class="nav-link {{isset($_COOKIE['activeOuterTab']) &&$_COOKIE['activeOuterTab'] == "#milling" ? ' active show ' : '' }}"
                           onclick="tabChanged(this,1)" href="#milling" data-toggle="tab" aria-expanded="false"
                           style="width:100%;height:50px;">

                            <div class="outerTabText" style="width:40%;float:left;">Milling</div>
                            <div style="width:40%;float:right;">
                                <span class="badge bg-info m-1 waitingBadge">{{count($wMilling)}} </span>
                                <span class="badge bg-info m-1 activeBadge">{{count($aMilling)}}</span>
                            </div>
                        </a>
                    </li>
                    <li class="nav-item outerTab" style="width:100%;height:100%;">
                        <a class="nav-link  {{isset($_COOKIE['activeOuterTab']) && $_COOKIE['activeOuterTab'] == "#sintering" ? ' active show ' : '' }}"
                           onclick="tabChanged(this,3)" href="#sintering" data-toggle="tab" aria-expanded="false"
                           style="width:100%;height:50px;">

                            <div class="outerTabText" style="width:40%;float:left;">Sintering</div>
                            <div style="width:40%;float:right;">
                                <span class="badge bg-info m-1 waitingBadge">{{count($wSintering)}} </span>
                                <span class="badge bg-info m-1 activeBadge">{{count($aSintering)}}</span>
                            </div>
                        </a>
                    </li>
                    <li class="nav-item outerTab" style="width:100%;height:100%;">
                        <a class="nav-link {{isset($_COOKIE['activeOuterTab']) && $_COOKIE['activeOuterTab'] == "#pressing" ? ' active show ' : '' }} "
                           onclick="tabChanged(this,4)" href="#pressing" data-toggle="tab" aria-expanded="false"
                           style="width:100%;height:50px;">

                            <div class="outerTabText" style="width:40%;float:left;">Pressing</div>
                            <div style="width:40%;float:right;">
                                <span class="badge bg-info m-1 waitingBadge">{{count($wPressing)}} </span>
                                <span class="badge bg-info m-1 activeBadge">{{count($aPressing)}}</span>
                            </div>
                        </a>
                    </li>
                    <li class="nav-item outerTab" style="width:100%;height:100%;">
                        <a class="nav-link {{isset($_COOKIE['activeOuterTab']) && $_COOKIE['activeOuterTab'] == "#finishing" ? ' active show ' : '' }}"
                           onclick="tabChanged(this,5)" href="#finishing" data-toggle="tab" aria-expanded="false"
                           style="width:100%;height:50px;">

                            <div class="outerTabText" style="width:40%;float:left;">Finishing</div>
                            <div style="width:40%;float:right;">
                                @php
                                    $c=0;
                                    foreach($wFinishing as $case)
                                    if ($case->shouldShowForFinishing())
                                    $c++;
                                @endphp
                                <span class="badge bg-info m-1 waitingBadge">{{$wFinishing}} </span>
                                <span class="badge bg-info m-1 activeBadge">{{count($aFinishing)}}</span>
                            </div>
                        </a>
                    </li>
                    <li class="nav-item outerTab" style="width:100%;height:100%;">
                        <a class="nav-link  {{isset($_COOKIE['activeOuterTab']) && $_COOKIE['activeOuterTab'] == "#QC" ? ' active show ' : '' }}"
                           onclick="tabChanged(this,6)" href="#QC" data-toggle="tab" aria-expanded="false"
                           style="width:100%;height:50px;">

                            <div class="outerTabText" style="width:40%;float:left;">QC</div>
                            <div style="width:40%;float:right;">
                                <span class="badge bg-info m-1 waitingBadge">{{count($wQC)}} </span>
                                <span class="badge bg-info m-1 activeBadge">{{count($aQC)}}</span>
                            </div>
                        </a>
                    </li>
                    <li class="nav-item outerTab" style="width:100%;height:100%;">
                        <a class="nav-link  {{isset($_COOKIE['activeOuterTab']) && $_COOKIE['activeOuterTab'] == "#delivery" ? ' active show ' : '' }}"
                           onclick="tabChanged(this,7)" href="#delivery" data-toggle="tab" aria-expanded="false"
                           style="width:100%;height:50px;">

                            <div class="outerTabText" style="width:40%;float:left;">Delivery</div>
                            <div style="width:40%;float:right;">
                                <span class="badge bg-info m-1 waitingBadge">{{count($wDelivery)}} </span>
                                <span class="badge bg-info m-1 activeBadge">{{count($aDelivery)}}</span>
                            </div>
                        </a>
                    </li>
                </ul>
                <div class="tab-content ">

                    <div class="tab-pane home-text p-4 {{isset($_COOKIE['activeOuterTab']) && $_COOKIE['activeOuterTab'] == "#design" ? ' active show ' : '' }}"
                         id="design">
                        <div class="col-lg-12 col-sm-12 stuffContainer">
                            <div class="tab-2 m-b-30">
                                <ul class="nav nav-tabs">
                                    <li class="nav-item innerTab">
                                        <a class="nav-link {{isset($_COOKIE['activeInner1']) && $_COOKIE['activeInner1'] == '#tab1' ? ' active show ' : 'x'  }}"
                                           onclick="innerTabChanged(this,1)" href="#tab1" data-toggle="tab"
                                           aria-expanded="false">Active Cases <span
                                                    class="badge bg-info m-1 activeBadge">{{$aDesign->count()}}</span></a>
                                    </li>
                                    <li class="nav-item innerTab">
                                        <a class="nav-link {{isset($_COOKIE['activeInner1'])&& $_COOKIE['activeInner1'] == '#tab2' ? ' active show ' : 'x'  }}"
                                           onclick="innerTabChanged(this,1)" href="#tab2" data-toggle="tab"
                                           aria-expanded="false">Waiting Cases <span
                                                    class="badge bg-info m-1 waitingBadge">{{$wDesign->count()}}</span></a>
                                    </li>

                                </ul>
                                <div class="tab-content ">
                                    <div class="tab-pane home-text  bg-white {{isset($_COOKIE['activeInner1']) && $_COOKIE['activeInner1'] == '#tab1' ? ' active show ' : 'x'  }} p-4"
                                         id="tab1">
                                        <div class="row">
                                            <div class="col-lg-12 col-sm-12 stuffContainer">

                                                <div class="card bg-white m-b-30 widthSetter">
                                                    <div class="card-body color-table">
                                                        <div class="card-title border-b mb-4">
                                                            <h5 style="color:steelblue"><b>Active Cases</b></h5>
                                                        </div>
                                                        <table class="table display responsive" style="width:100%">
                                                            <thead>
                                                            <tr>

                                                                <th>Doctor</th>
                                                                <th>Patient</th>
                                                                <th class="DeliDateHeaderOnDesktop" >Delivery Date</th>
                                                                <th class="DeliDateHeaderOnMob">D. Date</th>
                                                                <th>Assigned To</th>
                                                                <th>#</th>
                                                                <th>Tags</th>
                                                                <th style="width:20px"></th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                            @foreach ($aDesign as $case)

                                                                <tr class="" style="color:{{$color}}">

                                                                    <td><p class="">{{$case->client->name}}</p></td>
                                                                    <td><p class="">{{$case->patient_name}}</p></td>
                                                                    <td>
                                                                        <p class="">{{date_format(date_create($case->initDeliveryDate()),"d-M")}}</p>
                                                                    </td>
                                                                    <td>
                                                                        <p class="">{{$case->jobs->where('stage',1)->first()->assignedTo->first_name}}</p>
                                                                    </td>
                                                                    <td><p class="">{{$case->unitsAmount(1)}}</p></td>
                                                                    <td>

                                                                        @foreach($case->tags as $tag)
                                                                            <i title="{{$tag->originalTagRecord->text}}" style="color:{{$tag->originalTagRecord->color}}" class="{{$tag->originalTagRecord->icon}}  fa-lg"></i>
                                                                        @endforeach
                                                                    </td>
                                                                    <td style="overflow:visible;width:20px;">
                                                                        <button class="btn btn-secondary dropdown-toggle actionsBtn"
                                                                                type="button" id="dropdownMenuButton"
                                                                                data-toggle="dropdown"
                                                                                aria-haspopup="true"
                                                                                aria-expanded="false">

                                                                        </button>
                                                                        <div class="dropdown-menu"
                                                                             aria-labelledby="dropdownMenuButton">
                                                                            @if($case->jobs->where('stage',1)->first()->assignee == Auth()->user()->id)
                                                                                <a class="dropdown-item markDesignCaseAsComplete"
                                                                                   href="{{route('finish-case',['caseId'=> $case->id,'stage'=>1] )}}" >Complete</a>
                                                                            @endif
                                                                            @if(Auth()->user()->is_admin || ($permissions && ($permissions->contains('permission_id', 102))))
                                                                                <a class="dropdown-item"
                                                                                   href="{{route('edit-case-view',$case->id)}}">Edit
                                                                                    case</a>
                                                                            @endif
                                                                            <a class="dropdown-item"
                                                                               href="{{route('view-case', ['id' => $case->id, 'stage' =>1])}}">View
                                                                                case</a>
                                                                        </div>
                                                                    </td>
                                                                </tr>


                                                            @endforeach
                                                            </tbody>
                                                        </table>


                                                    </div>
                                                </div>

                                            </div>
                                        </div>

                                    </div>
                                    <div class="tab-pane bg-white {{isset($_COOKIE['activeInner1']) && $_COOKIE['activeInner1'] == '#tab2' ? ' active show ' : 'x'  }} p-4"
                                         id="tab2">
                                        <div class="row">
                                            <div class="col-lg-12 col-sm-12 stuffContainer">

                                                <div class="card bg-white m-b-30 widthSetter">
                                                    <div class="card-body color-table">
                                                        <div class="card-title border-b mb-4">
                                                            <h5 style="color:indianred"><b>Waiting Cases</b></h5>
                                                        </div>
                                                        <table class="table display responsive" style="width:100%">
                                                            <thead>
                                                            <tr>

                                                                <th>Doctor</th>
                                                                <th>Patient</th>
                                                                <th>Delivery Date</th>
                                                                <th>#</th>
                                                                <th>Tags</th>
                                                                <th></th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                            @foreach ($wDesign as $case)

                                                                <tr class="" style="color:{{$color}}">

                                                                    <td><p class="">{{$case->client->name}}</p></td>
                                                                    <td><p class="">{{$case->patient_name}}</p></td>
                                                                    <td>
                                                                        <p class="">{{date_format(date_create($case->initDeliveryDate()),"d-M")}}</p>
                                                                    </td>
                                                                    <td><p class="">{{$case->unitsAmount(1)}}</p></td>
                                                                    <td>

                                                                        @foreach($case->tags as $tag)
                                                                            <i title="{{$tag->originalTagRecord->text}}" style="color:{{$tag->originalTagRecord->color}}" class="{{$tag->originalTagRecord->icon}}  fa-lg"></i>
                                                                        @endforeach
                                                                    </td>
                                                                    <td style="overflow:visible">
                                                                        <button class="btn btn-secondary dropdown-toggle"
                                                                                type="button" id="dropdownMenuButton"
                                                                                data-toggle="dropdown"
                                                                                aria-haspopup="true"
                                                                                aria-expanded="false">

                                                                        </button>
                                                                        <div class="dropdown-menu"
                                                                             aria-labelledby="dropdownMenuButton">
                                                                            @if(Auth()->user()->is_admin || ($permissions && $permissions->contains('permission_id', 1)))
                                                                                <a class="dropdown-item"
                                                                                   href="{{route('assign-to-me',['caseId'=> $case->id,'stage'=>1] )}}">Assign
                                                                                    To Me</a>
                                                                            @endif
                                                                            <a class="dropdown-item"
                                                                               href="{{route('view-case', ['id' => $case->id, 'stage' =>1])}}">View
                                                                                case</a>
                                                                            @if(Auth()->user()->is_admin || ($permissions && ($permissions->contains('permission_id', 102)||$permissions->contains('permission_id', 1))))
                                                                                <a class="dropdown-item"
                                                                                   href="{{route('edit-case-view',$case->id)}}">Edit
                                                                                    case</a>
                                                                            @endif
                                                                        </div>
                                                                    </td>
                                                                </tr>


                                                            @endforeach

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane p-4 {{isset($_COOKIE['activeOuterTab']) && $_COOKIE['activeOuterTab'] == "#printing" ? ' active show ' : '' }}"
                         id="printing">
                        <div class="col-lg-12 col-sm-12 stuffContainer">
                            <div class="tab-2 m-b-30">
                                <ul class="nav nav-tabs">
                                    <li class="nav-item innerTab">
                                        <a class="nav-link {{isset($_COOKIE['activeInner3'])&& $_COOKIE['activeInner3'] == '#tabP1' ? ' active show ' : ''  }}"
                                           onclick="innerTabChanged(this,3)" href="#tabP1" data-toggle="tab"
                                           aria-expanded="false">Active Cases <span
                                                    class="badge bg-info m-1 activeBadge">{{$aPrinting->count()}}</span></a>
                                    </li>
                                    <li class="nav-item innerTab">
                                        <a class="nav-link {{isset($_COOKIE['activeInner3'])&& $_COOKIE['activeInner3'] == '#tabP2' ? ' active show ' : ''  }} "
                                           onclick="innerTabChanged(this,3)" href="#tabP2" data-toggle="tab"
                                           aria-expanded="false">Waiting Cases <span
                                                    class="badge bg-info m-1 waitingBadge">{{$wPrinting->count()}}</span></a>
                                    </li>

                                </ul>
                                <div class="tab-content ">
                                    <div class="tab-pane home-text bg-white {{isset($_COOKIE['activeInner3'])&& $_COOKIE['activeInner3'] == '#tabP1' ? ' active show ' : ''  }} p-4"
                                         id="tabP1">
                                        <div class="row">
                                            <div class="col-lg-12 col-sm-12 stuffContainer">

                                                <div class="card bg-white m-b-30 widthSetter">
                                                    <div class="card-body color-table">
                                                        <div class="card-title border-b mb-4">
                                                            <h5 style="color:steelblue"><b>Active Cases</b></h5>
                                                        </div>
                                                        <table class="table display responsive" style="width:100%">
                                                            <thead>
                                                            <tr>

                                                                <th>Doctor</th>
                                                                <th>Patient</th>
                                                                <th>Delivery Date</th>
                                                                <th>Asigned To</th>
                                                                <th>#</th>
                                                                <th>Tags</th>
                                                                <th></th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                            @foreach ($aPrinting as $case)

                                                                <tr class="" style="color:{{$color}}">

                                                                    <td><p class="">{{$case->client->name}}</p></td>
                                                                    <td><p class="">{{$case->patient_name}}</p></td>
                                                                    <td>
                                                                        <p class="">{{date_format(date_create($case->initDeliveryDate()),"d-M")}}</p>
                                                                    </td>

                                                                    <td>
                                                                        <p class="">{{$case->jobs->where('stage',3)->first()->assignedTo->first_name}}</p>
                                                                    </td>
                                                                    <td><p class="">{{$case->unitsAmount(3)}}</p></td>
                                                                    <td>

                                                                        @foreach($case->tags as $tag)
                                                                            <i title="{{$tag->originalTagRecord->text}}" style="color:{{$tag->originalTagRecord->color}}" class="{{$tag->originalTagRecord->icon}}  fa-lg"></i>
                                                                        @endforeach
                                                                    </td>
<td style="overflow:visible">
                                                                        <button class="btn btn-secondary dropdown-toggle"
                                                                                type="button" id="dropdownMenuButton"
                                                                                data-toggle="dropdown"
                                                                                aria-haspopup="true"
                                                                                aria-expanded="false">

                                                                        </button>
                                                                        <div class="dropdown-menu"
                                                                             aria-labelledby="dropdownMenuButton">
                                                                            @if($case->jobs->where('stage',3)->first()->assignee == Auth()->user()->id)
                                                                                <a class="dropdown-item"
                                                                                   href="{{route('finish-case',['caseId'=> $case->id,'stage'=>3] )}}">Complete</a>
                                                                            @endif
                                                                            @if(Auth()->user()->is_admin || ($permissions && ($permissions->contains('permission_id', 102))))
                                                                                <a class="dropdown-item"
                                                                                   href="{{route('edit-case-view',$case->id)}}">Edit
                                                                                    case</a>
                                                                            @endif
                                                                            <a class="dropdown-item"
                                                                               href="{{route('view-case', ['id' => $case->id, 'stage' =>3])}}">View
                                                                                case</a>
                                                                        </div>
                                                                    </td>
                                                                </tr>


                                                            @endforeach
                                                            </tbody>
                                                        </table>


                                                    </div>
                                                </div>

                                            </div>
                                        </div>

                                    </div>
                                    <div class="tab-pane bg-white {{isset($_COOKIE['activeInner3'])&&  $_COOKIE['activeInner3'] == '#tabP2' ? ' active show ' : ''  }} p-4"
                                         id="tabP2">
                                        <div class="row">
                                            <div class="col-lg-12 col-sm-12 stuffContainer">

                                                <div class="card bg-white m-b-30 widthSetter">
                                                    <div class="card-body color-table">
                                                        <div class="card-title border-b mb-4">
                                                            <h5 style="color:indianred"><b>Waiting Cases</b></h5>
                                                        </div>
                                                        <table class="table display responsive" style="width:100%">
                                                            <thead>
                                                            <tr>

                                                                <th>Doctor</th>
                                                                <th>Patient</th>
                                                                <th>Delivery Date</th>
                                                                <th>#</th>
                                                                <th>Tags</th>
                                                                <th></th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                            @foreach ($wPrinting as $case)

                                                                <tr class="" style="color:{{$color}}">

                                                                    <td><p class="">{{$case->client->name}}</p></td>
                                                                    <td><p class="">{{$case->patient_name}}</p></td>
                                                                    <td>
                                                                        <p class="">{{date_format(date_create($case->initDeliveryDate()),"d-M")}}</p>
                                                                    </td>
                                                                    <td><p class="">{{$case->unitsAmount(3)}}</p></td>
                                                                    <td>

                                                                        @foreach($case->tags as $tag)
                                                                            <i title="{{$tag->originalTagRecord->text}}" style="color:{{$tag->originalTagRecord->color}}" class="{{$tag->originalTagRecord->icon}}  fa-lg"></i>
                                                                        @endforeach
                                                                    </td>
<td style="overflow:visible">
                                                                        <button class="btn btn-secondary dropdown-toggle"
                                                                                type="button" id="dropdownMenuButton"
                                                                                data-toggle="dropdown"
                                                                                aria-haspopup="true"
                                                                                aria-expanded="false">

                                                                        </button>
                                                                        <div class="dropdown-menu"
                                                                             aria-labelledby="dropdownMenuButton">
                                                                            @if(Auth()->user()->is_admin || ($permissions && $permissions->contains('permission_id', 3)))
                                                                                <a class="dropdown-item"
                                                                                   href="{{route('assign-to-me',['caseId'=> $case->id,'stage'=>3] )}}">Assign
                                                                                    To Me</a>
                                                                            @endif

                                                                            <a class="dropdown-item"
                                                                               href="{{route('view-case', ['id' => $case->id, 'stage' =>3])}}">View
                                                                                case</a>
                                                                            @if(Auth()->user()->is_admin || ($permissions && ($permissions->contains('permission_id', 102))))
                                                                                <a class="dropdown-item"
                                                                                   href="{{route('edit-case-view',$case->id)}}">Edit
                                                                                    case</a>
                                                                            @endif
                                                                        </div>
                                                                    </td>
                                                                </tr>


                                                            @endforeach

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane p-4 {{isset($_COOKIE['activeOuterTab']) && $_COOKIE['activeOuterTab'] == "#milling" ? ' active show ' : '' }}"
                         id="milling">
                        <div class="col-lg-12 col-sm-12 stuffContainer">
                            <div class="tab-2 m-b-30">
                                <ul class="nav nav-tabs">
                                    <li class="nav-item innerTab">
                                        <a class="nav-link  {{isset($_COOKIE['activeInner2']) &&$_COOKIE['activeInner2'] == '#tabMill1' ? ' active show ' : ''  }}"
                                           onclick="innerTabChanged(this,2)" href="#tabMill1" data-toggle="tab"
                                           aria-expanded="false">Active Cases <span
                                                    class="badge bg-info m-1 activeBadge">{{$aMilling->count()}}</span></a>
                                    </li>
                                    <li class="nav-item innerTab">
                                        <a class="nav-link  {{isset($_COOKIE['activeInner2']) &&$_COOKIE['activeInner2'] == '#tabMill2' ? ' active show ' : ''  }}"
                                           onclick="innerTabChanged(this,2)" href="#tabMill2" data-toggle="tab"
                                           aria-expanded="false">Waiting Cases <span
                                                    class="badge bg-info m-1 waitingBadge">{{$wMilling->count()}}</span></a>
                                    </li>

                                </ul>
                                <div class="tab-content ">
                                    <div class="tab-pane home-text  bg-white {{isset($_COOKIE['activeInner2']) &&$_COOKIE['activeInner2'] == '#tabMill1' ? ' active show ' : ''  }} p-4"
                                         id="tabMill1">
                                        <div class="row">
                                            <div class="col-lg-12 col-sm-12 stuffContainer">

                                                <div class="card bg-white m-b-30 widthSetter">
                                                    <div class="card-body color-table">
                                                        <div class="card-title border-b mb-4">
                                                            <h5 style="color:steelblue"><b>Active Cases</b></h5>
                                                        </div>
                                                        <table class="table display responsive" style="width:100%">
                                                            <thead>
                                                            <tr>

                                                                <th>Doctor</th>
                                                                <th>Patient</th>
                                                                <th>Delivery Date</th>
                                                                <th>Asigned To</th>
                                                                <th>#</th>
                                                                <th>Tags</th>
                                                                <th></th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                            @foreach ($aMilling as $case)

                                                                <tr class="" style="color:{{$color}}">

                                                                    <td><p class="">{{$case->client->name}}</p></td>
                                                                    <td><p class="">{{$case->patient_name}}</p></td>
                                                                    <td>
                                                                        <p class="">{{date_format(date_create($case->initDeliveryDate()),"d-M")}}</p>
                                                                    </td>
                                                                    <td>
                                                                        <p class="">{{$case->jobs->where('stage',2)->first()->assignedTo->first_name}}</p>
                                                                    </td>
                                                                    <td><p class="">{{$case->unitsAmount(2)}}</p></td>
                                                                    <td>

                                                                        @foreach($case->tags as $tag)
                                                                            <i title="{{$tag->originalTagRecord->text}}" style="color:{{$tag->originalTagRecord->color}}" class="{{$tag->originalTagRecord->icon}}  fa-lg"></i>
                                                                        @endforeach
                                                                    </td>
<td style="overflow:visible">
                                                                        <button class="btn btn-secondary dropdown-toggle"
                                                                                type="button" id="dropdownMenuButton"
                                                                                data-toggle="dropdown"
                                                                                aria-haspopup="true"
                                                                                aria-expanded="false">

                                                                        </button>
                                                                        <div class="dropdown-menu"
                                                                             aria-labelledby="dropdownMenuButton">
                                                                            @if($case->jobs->where('stage',2)->first()->assignee == Auth()->user()->id)
                                                                                <a class="dropdown-item"
                                                                                   href="{{route('finish-case',['caseId'=> $case->id,'stage'=>2] )}}">Complete</a>
                                                                                <a class="dropdown-item"
                                                                                   data-toggle="modal"
                                                                                   data-target="#MEX{{$case->id}}"> <i
                                                                                            class="kt-nav__link-icon flaticon2-contract"></i>
                                                                                    <span class="kt-nav__link-text">Externally Milled</span>
                                                                                </a>
                                                                            @endif
                                                                            @if(Auth()->user()->is_admin || ($permissions && ($permissions->contains('permission_id', 102))))
                                                                                <a class="dropdown-item"
                                                                                   href="{{route('edit-case-view',$case->id)}}">Edit
                                                                                    case</a>
                                                                            @endif
                                                                            <a class="dropdown-item"
                                                                               href="{{route('view-case', ['id' => $case->id, 'stage' =>2])}}">View
                                                                                case</a>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <div class="modal" tabindex="-1" role="dialog"
                                                                     id="MEX{{$case->id}}">
                                                                    <form action="{{route('externally-milled')}}"
                                                                          method="POST">
                                                                        @csrf
                                                                        <input type="hidden" name="case_id"
                                                                               value="{{$case->id}}">
                                                                        <div class="modal-dialog" role="document">
                                                                            <div class="modal-content">
                                                                                <div class="modal-header">
                                                                                    <h5 class="modal-title">Case milling
                                                                                        information</h5>
                                                                                    <button type="button" class="close"
                                                                                            data-dismiss="modal"
                                                                                            aria-label="Close">
                                                                                        <span aria-hidden="true">&times;</span>
                                                                                    </button>
                                                                                </div>
                                                                                <div class="modal-body">
                                                                                    <div class="form-group row">
                                                                                        <div class="form-group col-6 lab_id">
                                                                                            <label for="lab_id">Lab
                                                                                                name: </label>
                                                                                            <select class="form-control"
                                                                                                    id="lab_id"
                                                                                                    name="lab_id">
                                                                                                <option selected>Select
                                                                                                    your lab
                                                                                                </option>
                                                                                                @foreach($labs as $lab)
                                                                                                    <option value="{{$lab->id}}">{{$lab->name}}</option>
                                                                                                @endforeach
                                                                                            </select>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="modal-footer">
                                                                                    <button type="submit"
                                                                                            class="btn btn-primary">Save
                                                                                        changes
                                                                                    </button>
                                                                                    <button type="button"
                                                                                            class="btn btn-secondary"
                                                                                            data-dismiss="modal">Close
                                                                                    </button>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </form>
                                                                </div>

                                                            @endforeach
                                                            </tbody>
                                                        </table>


                                                    </div>
                                                </div>

                                            </div>
                                        </div>

                                    </div>
                                    <div class="tab-pane bg-white {{isset($_COOKIE['activeInner2']) &&$_COOKIE['activeInner2'] == '#tabMill2' ? ' active show ' : ''  }} p-4"
                                         id="tabMill2">
                                        <div class="row">
                                            <div class="col-lg-12 col-sm-12 stuffContainer">

                                                <div class="card bg-white m-b-30 widthSetter">
                                                    <div class="card-body color-table">
                                                        <div class="card-title border-b mb-4">
                                                            <h5 style="color:indianred"><b>Waiting Cases</b></h5>
                                                        </div>
                                                        <table class="table display responsive" style="width:100%">
                                                            <thead>
                                                            <tr>

                                                                <th>Doctor</th>
                                                                <th>Patient</th>
                                                                <th>Delivery Date</th>
                                                                <th>#</th>
                                                                <th>Tags</th>
                                                                <th></th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                            @foreach ($wMilling as $case)

                                                                <tr class="" style="color:{{$color}}">

                                                                    <td><p class="">{{$case->client->name}}</p></td>
                                                                    <td><p class="">{{$case->patient_name}}</p></td>
                                                                    <td>
                                                                        <p class="">{{date_format(date_create($case->initDeliveryDate()),"d-M")}}</p>
                                                                    </td>
                                                                    <td><p class="">{{$case->unitsAmount(2)}}</p></td>
                                                                    <td>

                                                                        @foreach($case->tags as $tag)
                                                                            <i title="{{$tag->originalTagRecord->text}}" style="color:{{$tag->originalTagRecord->color}}" class="{{$tag->originalTagRecord->icon}}  fa-lg"></i>
                                                                        @endforeach
                                                                    </td>
<td style="overflow:visible">
                                                                        <button class="btn btn-secondary dropdown-toggle"
                                                                                type="button" id="dropdownMenuButton"
                                                                                data-toggle="dropdown"
                                                                                aria-haspopup="true"
                                                                                aria-expanded="false">

                                                                        </button>
                                                                        <div class="dropdown-menu"
                                                                             aria-labelledby="dropdownMenuButton">
                                                                            @if(Auth()->user()->is_admin || ($permissions && $permissions->contains('permission_id', 2)))
                                                                                <a class="dropdown-item"
                                                                                   href="{{route('assign-to-me',['caseId'=> $case->id,'stage'=>2] )}}">Assign
                                                                                    To Me</a>
                                                                            @endif

                                                                            <a class="dropdown-item"
                                                                               href="{{route('view-case', ['id' => $case->id, 'stage' =>2])}}">View
                                                                                case</a>
                                                                            @if(Auth()->user()->is_admin || ($permissions && ($permissions->contains('permission_id', 102))))
                                                                                <a class="dropdown-item"
                                                                                   href="{{route('edit-case-view',$case->id)}}">Edit
                                                                                    case</a>
                                                                            @endif
                                                                        </div>
                                                                    </td>
                                                                </tr>


                                                            @endforeach

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane p-4 {{isset($_COOKIE['activeOuterTab']) && $_COOKIE['activeOuterTab'] == "#pressing" ? ' active show ' : '' }}"
                         id="pressing">
                        <div class="col-lg-12 col-sm-12 stuffContainer">
                            <div class="tab-2 m-b-30">
                                <ul class="nav nav-tabs">
                                    <li class="nav-item innerTab">
                                        <a class="nav-link {{isset($_COOKIE['activeInner5']) &&$_COOKIE['activeInner5'] == '#tabPress1' ? ' active show ' : ''  }}"
                                           onclick="innerTabChanged(this,5)" href="#tabPress1" data-toggle="tab"
                                           aria-expanded="false">Active Cases <span
                                                    class="badge bg-info m-1 activeBadge">{{$aPressing->count()}}</span></a>
                                    </li>
                                    <li class="nav-item innerTab">
                                        <a class="nav-link {{isset($_COOKIE['activeInner5']) &&$_COOKIE['activeInner5'] == '#tabPress2' ? ' active show ' : ''  }}"
                                           onclick="innerTabChanged(this,5)" href="#tabPress2" data-toggle="tab"
                                           aria-expanded="false">Waiting Cases <span
                                                    class="badge bg-info m-1 waitingBadge">{{$wPressing->count()}}</span></a>
                                    </li>

                                </ul>
                                <div class="tab-content ">
                                    <div class="tab-pane bg-white home-text  {{isset($_COOKIE['activeInner5']) &&$_COOKIE['activeInner5'] == '#tabPress1' ? ' active show ' : ''  }} p-4"
                                         id="tabPress1">
                                        <div class="row">
                                            <div class="col-lg-12 col-sm-12 stuffContainer">

                                                <div class="card bg-white m-b-30 widthSetter">
                                                    <div class="card-body color-table">
                                                        <div class="card-title border-b mb-4">
                                                            <h5 style="color:steelblue"><b>Active Cases</b></h5>
                                                        </div>
                                                        <table class="table display responsive" style="width:100%">
                                                            <thead>
                                                            <tr>

                                                                <th>Doctor</th>
                                                                <th>Patient</th>
                                                                <th>Delivery Date</th>
                                                                <th>Asigned To</th>
                                                                <th>#</th>
                                                                <th>Tags</th>
                                                                <th></th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                            @foreach ($aPressing as $case)

                                                                <tr class="" style="color:{{$color}}">

                                                                    <td><p class="">{{$case->client->name}}</p></td>
                                                                    <td><p class="">{{$case->patient_name}}</p></td>
                                                                    <td>
                                                                        <p class="">{{date_format(date_create($case->initDeliveryDate()),"d-M")}}</p>
                                                                    </td>
                                                                    <td>
                                                                        <p class="">{{$case->jobs->where('stage',5)->first()->assignedTo->first_name}}</p>
                                                                    </td>
                                                                    <td><p class="">{{$case->unitsAmount(5)}}</p></td>
                                                                    <td>

                                                                        @foreach($case->tags as $tag)
                                                                            <i title="{{$tag->originalTagRecord->text}}" style="color:{{$tag->originalTagRecord->color}}" class="{{$tag->originalTagRecord->icon}}  fa-lg"></i>
                                                                        @endforeach
                                                                    </td>
<td style="overflow:visible">
                                                                        <button class="btn btn-secondary dropdown-toggle"
                                                                                type="button" id="dropdownMenuButton"
                                                                                data-toggle="dropdown"
                                                                                aria-haspopup="true"
                                                                                aria-expanded="false">

                                                                        </button>
                                                                        <div class="dropdown-menu"
                                                                             aria-labelledby="dropdownMenuButton">
                                                                            @if($case->jobs->where('stage',5)->first()->assignee == Auth()->user()->id)
                                                                                <a class="dropdown-item"
                                                                                   href="{{route('finish-case',['caseId'=> $case->id,'stage'=>5] )}}">Complete</a>
                                                                            @endif
                                                                            @if(Auth()->user()->is_admin || ($permissions && ($permissions->contains('permission_id', 102))))
                                                                                <a class="dropdown-item"
                                                                                   href="{{route('edit-case-view',$case->id)}}">Edit
                                                                                    case</a>
                                                                            @endif
                                                                            <a class="dropdown-item"
                                                                               href="{{route('view-case', ['id' => $case->id, 'stage' =>5])}}">View
                                                                                case</a>
                                                                        </div>
                                                                    </td>
                                                                </tr>


                                                            @endforeach
                                                            </tbody>
                                                        </table>


                                                    </div>
                                                </div>

                                            </div>
                                        </div>

                                    </div>
                                    <div class="tab-pane  bg-white {{isset($_COOKIE['activeInner5']) &&$_COOKIE['activeInner5'] == '#tabPress2' ? ' active show ' : ''  }} p-4"
                                         id="tabPress2">
                                        <div class="row">
                                            <div class="col-lg-12 col-sm-12 stuffContainer">

                                                <div class="card bg-white m-b-30 widthSetter">
                                                    <div class="card-body color-table">
                                                        <div class="card-title border-b mb-4">
                                                            <h5 style="color:indianred"><b>Waiting Cases</b></h5>
                                                        </div>
                                                        <table class="table display responsive" style="width:100%">
                                                            <thead>
                                                            <tr>

                                                                <th>Doctor</th>
                                                                <th>Patient</th>
                                                                <th>Delivery Date</th>
                                                                <th>#</th>
                                                                <th>Tags</th>
                                                                <th></th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                            @foreach ($wPressing as $case)

                                                                <tr class="" style="color:{{$color}}">

                                                                    <td><p class="">{{$case->client->name}}</p></td>
                                                                    <td><p class="">{{$case->patient_name}}</p></td>
                                                                    <td>
                                                                        <p class="">{{date_format(date_create($case->initDeliveryDate()),"d-M")}}</p>
                                                                    </td>
                                                                    <td><p class="">{{$case->unitsAmount(5)}}</p></td>
                                                                    <td>

                                                                        @foreach($case->tags as $tag)
                                                                            <i title="{{$tag->originalTagRecord->text}}" style="color:{{$tag->originalTagRecord->color}}" class="{{$tag->originalTagRecord->icon}}  fa-lg"></i>
                                                                        @endforeach
                                                                    </td>
<td style="overflow:visible">
                                                                        <button class="btn btn-secondary dropdown-toggle"
                                                                                type="button" id="dropdownMenuButton"
                                                                                data-toggle="dropdown"
                                                                                aria-haspopup="true"
                                                                                aria-expanded="false">

                                                                        </button>
                                                                        <div class="dropdown-menu"
                                                                             aria-labelledby="dropdownMenuButton">
                                                                            @if(Auth()->user()->is_admin || ($permissions && $permissions->contains('permission_id', 5)))
                                                                                <a class="dropdown-item"
                                                                                   href="{{route('assign-to-me',['caseId'=> $case->id,'stage'=>5] )}}">Assign
                                                                                    To Me</a>
                                                                            @endif
                                                                            <a class="dropdown-item"
                                                                               href="{{route('view-case', ['id' => $case->id, 'stage' =>5])}}">View
                                                                                case</a>
                                                                            @if(Auth()->user()->is_admin || ($permissions && ($permissions->contains('permission_id', 102))))
                                                                                <a class="dropdown-item"
                                                                                   href="{{route('edit-case-view',$case->id)}}">Edit
                                                                                    case</a>
                                                                            @endif
                                                                        </div>
                                                                    </td>
                                                                </tr>


                                                            @endforeach

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane p-4 {{isset($_COOKIE['activeOuterTab']) && $_COOKIE['activeOuterTab'] == "#sintering" ? ' active show ' : '' }}"
                         id="sintering">
                        <div class="col-lg-12 col-sm-12 stuffContainer">
                            <div class="tab-2 m-b-30">
                                <ul class="nav nav-tabs">
                                    <li class="nav-item innerTab">
                                        <a class="nav-link {{isset($_COOKIE['activeInner4']) && $_COOKIE['activeInner4'] == '#tabSinter1' ? ' active show ' : ''  }}"
                                           onclick="innerTabChanged(this,4)" href="#tabSinter1" data-toggle="tab"
                                           aria-expanded="false">Active Cases <span
                                                    class="badge bg-info m-1 activeBadge">{{$aSintering->count()}}</span></a>
                                    </li>
                                    <li class="nav-item innerTab">
                                        <a class="nav-link {{isset($_COOKIE['activeInner4']) &&$_COOKIE['activeInner4'] == '#tabSinter2' ? ' active show ' : ''  }}"
                                           onclick="innerTabChanged(this,4)" href="#tabSinter2" data-toggle="tab"
                                           aria-expanded="false">Waiting Cases <span
                                                    class="badge bg-info m-1 waitingBadge">{{$wSintering->count()}}</span></a>
                                    </li>

                                </ul>
                                <div class="tab-content ">
                                    <div class="tab-pane bg-white home-text  {{isset($_COOKIE['activeInner4']) && $_COOKIE['activeInner4'] == '#tabSinter1' ? ' active show ' : ''  }} p-4"
                                         id="tabSinter1">
                                        <div class="row">
                                            <div class="col-lg-12 col-sm-12 stuffContainer">

                                                <div class="card bg-white m-b-30 widthSetter">
                                                    <div class="card-body color-table">
                                                        <div class="card-title border-b mb-4">
                                                            <h5 style="color:steelblue"><b>Active Cases</b></h5>
                                                        </div>
                                                        <table class="table display responsive" style="width:100%">
                                                            <thead>
                                                            <tr>

                                                                <th>Doctor</th>
                                                                <th>Patient</th>
                                                                <th>Delivery Date</th>
                                                                <th>Asigned To</th>
                                                                <th>#</th>
                                                                <th>Tags</th>
                                                                <th></th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                            @foreach ($aSintering as $case)

                                                                <tr class="" style="color:{{$color}}">

                                                                    <td><p class="">{{$case->client->name}}</p></td>
                                                                    <td><p class="">{{$case->patient_name}}</p></td>
                                                                    <td>
                                                                        <p class="">{{date_format(date_create($case->initDeliveryDate()),"d-M")}}</p>
                                                                    </td>
                                                                    <td>
                                                                        <p class="">{{$case->jobs->where('stage',4)->first()->assignedTo->first_name}}</p>
                                                                    </td>
                                                                    <td><p class="">{{$case->unitsAmount(4)}}</p></td>
                                                                    <td>

                                                                        @foreach($case->tags as $tag)
                                                                            <i title="{{$tag->originalTagRecord->text}}" style="color:{{$tag->originalTagRecord->color}}" class="{{$tag->originalTagRecord->icon}}  fa-lg"></i>
                                                                        @endforeach
                                                                    </td>
                                                                                <td style="overflow:visible">
                                                                        <button class="btn btn-secondary dropdown-toggle"
                                                                                type="button" id="dropdownMenuButton"
                                                                                data-toggle="dropdown"
                                                                                aria-haspopup="true"
                                                                                aria-expanded="false">

                                                                        </button>
                                                                        <div class="dropdown-menu"
                                                                             aria-labelledby="dropdownMenuButton">
                                                                            @if($case->jobs->where('stage',4)->first()->assignee == Auth()->user()->id)
                                                                                <a class="dropdown-item"
                                                                                   href="{{route('finish-case',['caseId'=> $case->id,'stage'=>4] )}}">Complete</a>
                                                                            @endif
                                                                            @if(Auth()->user()->is_admin || ($permissions && ($permissions->contains('permission_id', 102))))
                                                                                <a class="dropdown-item"
                                                                                   href="{{route('edit-case-view',$case->id)}}">Edit
                                                                                    case</a>
                                                                            @endif
                                                                            <a class="dropdown-item"
                                                                               href="{{route('view-case', ['id' => $case->id, 'stage' =>4])}}">View
                                                                                case</a>
                                                                        </div>
                                                                    </td>
                                                                </tr>


                                                            @endforeach
                                                            </tbody>
                                                        </table>


                                                    </div>
                                                </div>

                                            </div>
                                        </div>

                                    </div>
                                    <div class="tab-pane bg-white home-text  {{isset($_COOKIE['activeInner4']) &&$_COOKIE['activeInner4'] == '#tabSinter2' ? ' active show ' : ''  }} p-4"
                                         id="tabSinter2">
                                        <div class="row">
                                            <div class="col-lg-12 col-sm-12 stuffContainer">

                                                <div class="card bg-white m-b-30 widthSetter">
                                                    <div class="card-body color-table">
                                                        <div class="card-title border-b mb-4">
                                                            <h5 style="color:indianred"><b>Waiting Cases</b></h5>
                                                        </div>
                                                        <table class="table display responsive" style="width:100%">
                                                            <thead>
                                                            <tr>

                                                                <th>Doctor</th>
                                                                <th>Patient</th>
                                                                <th>Delivery Date</th>
                                                                <th>#</th>
                                                                <th>Tags</th>
                                                                <th></th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                            @foreach ($wSintering as $case)

                                                                <tr class="" style="color:{{$color}}">

                                                                    <td><p class="">{{$case->client->name}}</p></td>
                                                                    <td><p class="">{{$case->patient_name}}</p></td>
                                                                    <td>
                                                                        <p class="">{{date_format(date_create($case->initDeliveryDate()),"d-M")}}</p>
                                                                    </td>
                                                                    <td><p class="">{{$case->unitsAmount(4)}}</p></td>
                                                                    <td>

                                                                        @foreach($case->tags as $tag)
                                                                            <i title="{{$tag->originalTagRecord->text}}" style="color:{{$tag->originalTagRecord->color}}" class="{{$tag->originalTagRecord->icon}}  fa-lg"></i>
                                                                        @endforeach
                                                                    </td>
<td style="overflow:visible">
                                                                        <button class="btn btn-secondary dropdown-toggle"
                                                                                type="button" id="dropdownMenuButton"
                                                                                data-toggle="dropdown"
                                                                                aria-haspopup="true"
                                                                                aria-expanded="false">

                                                                        </button>
                                                                        <div class="dropdown-menu"
                                                                             aria-labelledby="dropdownMenuButton">
                                                                            @if(Auth()->user()->is_admin || ($permissions && $permissions->contains('permission_id', 4)))
                                                                                <a class="dropdown-item"
                                                                                   href="{{route('assign-to-me',['caseId'=> $case->id,'stage'=>4] )}}">Assign
                                                                                    To Me</a>
                                                                            @endif
                                                                            <a class="dropdown-item"
                                                                               href="{{route('view-case', ['id' => $case->id, 'stage' =>4])}}">View
                                                                                case</a>
                                                                            @if(Auth()->user()->is_admin || ($permissions && ($permissions->contains('permission_id', 102))))
                                                                                <a class="dropdown-item"
                                                                                   href="{{route('edit-case-view',$case->id)}}">Edit
                                                                                    case</a>
                                                                            @endif
                                                                        </div>
                                                                    </td>
                                                                </tr>


                                                            @endforeach

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane p-4 {{isset($_COOKIE['activeOuterTab']) && $_COOKIE['activeOuterTab'] == "#finishing" ? ' active show ' : '' }}"
                         id="finishing">
                        <div class="col-lg-12 col-sm-12 stuffContainer">
                            <div class="tab-2 m-b-30">
                                <ul class="nav nav-tabs">
                                    <li class="nav-item innerTab">
                                        <a class="nav-link {{isset($_COOKIE['activeInner6']) && $_COOKIE['activeInner6'] == '#tabFinishing1' ? ' active show ' : ''  }}"
                                           onclick="innerTabChanged(this,6)" href="#tabFinishing1" data-toggle="tab"
                                           aria-expanded="false">Active Cases




                                            <span
                                                    class="badge bg-info m-1 activeBadge">{{$aFinishing->count()}}</span></a>
                                    </li>
                                    <li class="nav-item innerTab">
                                        <a class="nav-link {{isset($_COOKIE['activeInner6']) && $_COOKIE['activeInner6'] == '#tabFinishing2' ? ' active show ' : ''  }}"
                                           onclick="innerTabChanged(this,6)" href="#tabFinishing2" data-toggle="tab"
                                           aria-expanded="false">Waiting Cases

                                            @php
                                                $x=0;
                                                foreach($wFinishing as $case)
                                                if ($case->shouldShowForFinishing())
                                                $x++;
                                            @endphp

                                            <span
                                                    class="badge bg-info m-1 waitingBadge">{{$x}}</span></a>
                                    </li>

                                </ul>
                                <div class="tab-content ">
                                    <div class="tab-pane bg-white home-text  {{isset($_COOKIE['activeInner6']) && $_COOKIE['activeInner6'] == '#tabFinishing1' ? ' active show ' : ''  }} p-4"
                                         id="tabFinishing1">
                                        <div class="row">
                                            <div class="col-lg-12 col-sm-12 stuffContainer">

                                                <div class="card bg-white m-b-30 widthSetter">
                                                    <div class="card-body color-table">
                                                        <div class="card-title border-b mb-4">
                                                            <h5 style="color:steelblue"><b>Active Cases</b></h5>
                                                        </div>
                                                        <table class="table display responsive" style="width:100%">
                                                            <thead>
                                                            <tr>

                                                                <th>Doctor</th>
                                                                <th>Patient</th>
                                                                <th>Delivery Date</th>
                                                                <th>Assigned To</th>
                                                                <th>#</th>
                                                                <th>Tags</th>
                                                                <th></th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                            @foreach ($aFinishing as $case)

                                                                <tr class="" style="color:{{$color}}">

                                                                    <td><p class="">{{$case->client->name}}</p></td>
                                                                    <td><p class="">{{$case->patient_name}}</p></td>
                                                                    <td>
                                                                        <p class="">{{date_format(date_create($case->initDeliveryDate()),"d-M")}}</p>
                                                                    </td>
                                                                    <td>
                                                                        <p class="">{{$case->jobs->where('stage',6)->first()->assignedTo->first_name}}</p>
                                                                    </td>
                                                                    <td><p class="">{{$case->unitsAmount(6)}}</p></td>
                                                                    <td>

                                                                        @foreach($case->tags as $tag)
                                                                            <i title="{{$tag->originalTagRecord->text}}" style="color:{{$tag->originalTagRecord->color}}" class="{{$tag->originalTagRecord->icon}}  fa-lg"></i>
                                                                        @endforeach
                                                                    </td>
<td style="overflow:visible">
                                                                        <button class="btn btn-secondary dropdown-toggle"
                                                                                type="button" id="dropdownMenuButton"
                                                                                data-toggle="dropdown"
                                                                                aria-haspopup="true"
                                                                                aria-expanded="false">

                                                                        </button>
                                                                        <div class="dropdown-menu"
                                                                             aria-labelledby="dropdownMenuButton">
                                                                            @if($case->jobs->where('stage',6)->first()->assignee == Auth()->user()->id)
                                                                                <a class="dropdown-item"
                                                                                   href="{{route('finish-case',['caseId'=> $case->id,'stage'=>6] )}}">Complete</a>
                                                                            @endif
                                                                            @if(Auth()->user()->is_admin || ($permissions && ($permissions->contains('permission_id', 102))))
                                                                                <a class="dropdown-item"
                                                                                   href="{{route('edit-case-view',$case->id)}}">Edit
                                                                                    case</a>
                                                                            @endif
                                                                            <a class="dropdown-item"
                                                                               href="{{route('view-case', ['id' => $case->id, 'stage' =>6])}}">View
                                                                                case</a>
                                                                        </div>
                                                                    </td>
                                                                </tr>


                                                            @endforeach
                                                            </tbody>
                                                        </table>


                                                    </div>
                                                </div>

                                            </div>
                                        </div>

                                    </div>
                                    <div class="tab-pane bg-white home-text  {{isset($_COOKIE['activeInner6']) && $_COOKIE['activeInner6'] == '#tabFinishing2' ? ' active show ' : ''  }} p-4"
                                         id="tabFinishing2">
                                        <div class="row">
                                            <div class="col-lg-12 col-sm-12 stuffContainer">

                                                <div class="card bg-white m-b-30 widthSetter">
                                                    <div class="card-body color-table">
                                                        <div class="card-title border-b mb-4">
                                                            <h5 style="color:indianred"><b>Waiting Cases</b></h5>
                                                        </div>
                                                        <table class="table display responsive" style="width:100%">
                                                            <thead>
                                                            <tr>

                                                                <th>Doctor</th>
                                                                <th>Patient</th>
                                                                <th>Delivery Date</th>
                                                                <th>#</th>
                                                                <th>Tags</th>
                                                                <th></th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                            @foreach ($wFinishing as $case)
                                                                @php
                                                                   $notReady=false;
                                                                   if (!$case->shouldShowForFinishing()) continue;
                                                                   if(!$case->allUnitsAtFinishing())
                                                                   $notReady=true;
                                                                @endphp

                                                                <tr class="" style="color:{{$color}}">

                                                                    <td><p class="">{{$case->client->name}}</p></td>
                                                                    <td><p class="">{{$case->patient_name  }}@if($notReady) <span style="float:right; line-height: 1;color:#ffa400;font-size: 9px;">
                                                                            Not <br>
                                                                            Ready
                                                                            </span>
                                                                        @endif
                                                                        </p></td>
                                                                    <td>
                                                                        <p class="">{{date_format(date_create($case->initDeliveryDate()),"d-M")}}</p>
                                                                    </td>
                                                                    <td><p class="">{{$case->unitsAmount(6)}}</p></td>
                                                                    <td>

                                                                        @foreach($case->tags as $tag)
                                                                            <i title="{{$tag->originalTagRecord->text}}" style="color:{{$tag->originalTagRecord->color}}" class="{{$tag->originalTagRecord->icon}}  fa-lg"></i>
                                                                        @endforeach
                                                                    </td>
<td style="overflow:visible">
                                                                        <button class="btn btn-secondary dropdown-toggle"
                                                                                type="button" id="dropdownMenuButton"
                                                                                data-toggle="dropdown"
                                                                                aria-haspopup="true"
                                                                                aria-expanded="false">

                                                                        </button>
                                                                        <div class="dropdown-menu"
                                                                             aria-labelledby="dropdownMenuButton">
                                                                            @if(Auth()->user()->is_admin || ($permissions && $permissions->contains('permission_id', 6)))
                                                                                <a class="dropdown-item"
                                                                                   href="{{route('assign-to-me',['caseId'=> $case->id,'stage'=>6] )}}">Assign
                                                                                    To Me</a>
                                                                            @endif
                                                                            <a class="dropdown-item"
                                                                               href="{{route('view-case', ['id' => $case->id, 'stage' =>6])}}">View
                                                                                case</a>
                                                                            @if(Auth()->user()->is_admin || ($permissions && ($permissions->contains('permission_id', 102))))
                                                                                <a class="dropdown-item"
                                                                                   href="{{route('edit-case-view',$case->id)}}">Edit
                                                                                    case</a>
                                                                            @endif
                                                                        </div>
                                                                    </td>
                                                                </tr>


                                                            @endforeach

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane p-4 {{isset($_COOKIE['activeOuterTab']) && $_COOKIE['activeOuterTab'] == "#QC" ? ' active show ' : '' }}"
                         id="QC">
                        <div class="col-lg-12 col-sm-12 stuffContainer">
                            <div class="tab-2 m-b-30">
                                <ul class="nav nav-tabs">
                                    <li class="nav-item innerTab">
                                        <a class="nav-link {{isset($_COOKIE['activeInner7']) &&$_COOKIE['activeInner7'] == '#tabQC1' ? ' active show ' : ''  }}"
                                           onclick="innerTabChanged(this,7)" href="#tabQC1" data-toggle="tab"
                                           aria-expanded="false">Active Cases <span
                                                    class="badge bg-info m-1 activeBadge">{{$aQC->count()}}</span></a>
                                    </li>
                                    <li class="nav-item innerTab">
                                        <a class="nav-link {{isset($_COOKIE['activeInner7']) &&$_COOKIE['activeInner7'] == '#tabQC2' ? ' active show ' : ''  }}"
                                           onclick="innerTabChanged(this,7)" href="#tabQC2" data-toggle="tab"
                                           aria-expanded="false">Waiting Cases <span
                                                    class="badge bg-info m-1 waitingBadge">{{$wQC->count()}}</span></a>
                                    </li>

                                </ul>
                                <div class="tab-content ">
                                    <div class="tab-pane bg-white home-text  {{isset($_COOKIE['activeInner7']) &&$_COOKIE['activeInner7'] == '#tabQC1' ? ' active show ' : ''  }} p-4"
                                         id="tabQC1">
                                        <div class="row">
                                            <div class="col-lg-12 col-sm-12 stuffContainer">

                                                <div class="card bg-white m-b-30 widthSetter">
                                                    <div class="card-body color-table">
                                                        <div class="card-title border-b mb-4">
                                                            <h5 style="color:steelblue"><b>Active Cases</b></h5>
                                                        </div>
                                                        <table class="table display responsive" style="width:100%">
                                                            <thead>
                                                            <tr>

                                                                <th>Doctor</th>
                                                                <th>Patient</th>
                                                                <th>Delivery Date</th>
                                                                <th>Asigned To</th>
                                                                <th>#</th>
                                                                <th>Tags</th>
                                                                <th></th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                            @foreach ($aQC as $case)

                                                                <tr class="" style="color:{{$color}}">

                                                                    <td><p class="">{{$case->client->name}}</p></td>
                                                                    <td><p class="">{{$case->patient_name}}</p></td>
                                                                    <td>
                                                                        <p class="">{{date_format(date_create($case->initDeliveryDate()),"d-M")}}</p>
                                                                    </td>
                                                                    <td>
                                                                        <p class="">{{$case->jobs->where('stage',7)->first()->assignedTo->first_name}}</p>
                                                                    </td>
                                                                    <td><p class="">{{$case->unitsAmount(7)}}</p></td>
                                                                    <td>

                                                                        @foreach($case->tags as $tag)
                                                                            <i title="{{$tag->originalTagRecord->text}}" style="color:{{$tag->originalTagRecord->color}}" class="{{$tag->originalTagRecord->icon}}  fa-lg"></i>
                                                                        @endforeach
                                                                    </td>
<td style="overflow:visible">
                                                                        <button class="btn btn-secondary dropdown-toggle"
                                                                                type="button" id="dropdownMenuButton"
                                                                                data-toggle="dropdown"
                                                                                aria-haspopup="true"
                                                                                aria-expanded="false">

                                                                        </button>
                                                                        <div class="dropdown-menu"
                                                                             aria-labelledby="dropdownMenuButton">
                                                                            @if($case->jobs->where('stage',7)->first()->assignee == Auth()->user()->id)
                                                                                <a class="dropdown-item"
                                                                                   href="{{route('finish-case',['caseId'=> $case->id,'stage'=>7] )}}">Complete</a>
                                                                            @endif
                                                                            @if(Auth()->user()->is_admin || ($permissions && ($permissions->contains('permission_id', 102))))
                                                                                <a class="dropdown-item"
                                                                                   href="{{route('edit-case-view',$case->id)}}">Edit
                                                                                    case</a>
                                                                            @endif
                                                                            <a class="dropdown-item"
                                                                               href="{{route('view-case', ['id' => $case->id, 'stage' =>7])}}">View
                                                                                case</a>
                                                                        </div>
                                                                    </td>
                                                                </tr>


                                                            @endforeach
                                                            </tbody>
                                                        </table>


                                                    </div>
                                                </div>

                                            </div>
                                        </div>

                                    </div>
                                    <div class="tab-pane bg-white home-text  {{isset($_COOKIE['activeInner7']) &&$_COOKIE['activeInner7'] == '#tabQC2' ? ' active show ' : ''  }} p-4"
                                         id="tabQC2">
                                        <div class="row">
                                            <div class="col-lg-12 col-sm-12 stuffContainer">

                                                <div class="card bg-white m-b-30 widthSetter">
                                                    <div class="card-body color-table">
                                                        <div class="card-title border-b mb-4">
                                                            <h5 style="color:indianred"><b>Waiting Cases</b></h5>
                                                        </div>
                                                        <table class="table display responsive" style="width:100%">
                                                            <thead>
                                                            <tr>

                                                                <th>Doctor</th>
                                                                <th>Patient</th>
                                                                <th>Delivery Date</th>
                                                                <th>#</th>
                                                                <th>Tags</th>
                                                                <th></th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                            @foreach ($wQC as $case)

                                                                <tr class="" style="color:{{$color}}">

                                                                    <td><p class="">{{$case->client->name}}</p></td>
                                                                    <td><p class="">{{$case->patient_name}}</p></td>
                                                                    <td>
                                                                        <p class="">{{date_format(date_create($case->initDeliveryDate()),"d-M")}}</p>
                                                                    </td>
                                                                    <td><p class="">{{$case->unitsAmount(7)}}</p></td>
                                                                    <td>

                                                                        @foreach($case->tags as $tag)
                                                                            <i title="{{$tag->originalTagRecord->text}}" style="color:{{$tag->originalTagRecord->color}}" class="{{$tag->originalTagRecord->icon}}  fa-lg"></i>
                                                                        @endforeach
                                                                    </td>
<td style="overflow:visible">
                                                                        <button class="btn btn-secondary dropdown-toggle"
                                                                                type="button" id="dropdownMenuButton"
                                                                                data-toggle="dropdown"
                                                                                aria-haspopup="true"
                                                                                aria-expanded="false">

                                                                        </button>
                                                                        <div class="dropdown-menu"
                                                                             aria-labelledby="dropdownMenuButton">
                                                                            @if(Auth()->user()->is_admin || ($permissions && $permissions->contains('permission_id', 7)))
                                                                                <a class="dropdown-item"
                                                                                   href="{{route('assign-to-me',['caseId'=> $case->id,'stage'=>7] )}}">Assign
                                                                                    To Me</a>
                                                                            @endif
                                                                            <a class="dropdown-item"
                                                                               href="{{route('view-case', ['id' => $case->id, 'stage' =>7])}}">View
                                                                                case</a>
                                                                            @if(Auth()->user()->is_admin || ($permissions && ($permissions->contains('permission_id', 102))))
                                                                                <a class="dropdown-item"
                                                                                   href="{{route('edit-case-view',$case->id)}}">Edit
                                                                                    case</a>
                                                                            @endif
                                                                        </div>
                                                                    </td>
                                                                </tr>


                                                            @endforeach

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane p-4 {{isset($_COOKIE['activeOuterTab']) && $_COOKIE['activeOuterTab'] == "#delivery" ? ' active show ' : '' }}"
                         id="delivery">
                        <div class="row">
                            <div class="col-12">
                                <div class="col-lg-12 col-sm-12 stuffContainer">
                                    <div class="tab-2 m-b-30">
                                        <ul class="nav nav-tabs">
                                            <li class="nav-item innerTab">
                                                <a class="nav-link {{isset($_COOKIE['activeInner8']) && $_COOKIE['activeInner8'] == '#tabDeli1' ? '  active show  ' : ''  }}"
                                                   onclick="innerTabChanged(this,8)" href="#tabDeli1" data-toggle="tab"
                                                   aria-expanded="false">Active Cases <span
                                                            class="badge bg-info m-1 activeBadge">{{$aDelivery->count()}}</span></a>
                                            </li>
                                            <li class="nav-item innerTab">
                                                <a class="nav-link {{isset($_COOKIE['activeInner8']) && $_COOKIE['activeInner8'] == '#tabDeli2' ? '  active show  ' : ''  }}"
                                                   onclick="innerTabChanged(this,8)" href="#tabDeli2" data-toggle="tab"
                                                   aria-expanded="false">Waiting Cases <span
                                                            class="badge bg-info m-1 waitingBadge">{{$wDelivery->count()}}</span></a>
                                            </li>

                                        </ul>
                                        <div class="tab-content ">
                                            <div class="tab-pane bg-white home-text  {{isset($_COOKIE['activeInner8']) && $_COOKIE['activeInner8'] == '#tabDeli1' ? '  active show  ' : ''  }} p-4"
                                                 id="tabDeli1">
                                                <div class="row">
                                                    <div class="col-lg-12 col-sm-12 stuffContainer">

                                                        <div class="card bg-white m-b-30 widthSetter">
                                                            <div class="card-body color-table">
                                                                <div class="card-title border-b mb-4">
                                                                    <h5 style="color:steelblue"><b>Active Cases</b></h5>
                                                                </div>
                                                                <table class="table display responsive"
                                                                       style="width:100%">
                                                                    <thead>
                                                                    <tr>

                                                                        <th>Doctor</th>
                                                                        <th>Patient</th>
                                                                        <th>Delivery Date</th>
                                                                        <th>Asigned To</th>
                                                                        <th>#</th>
                                                                <th>Tags</th>
                                                                        <th></th>
                                                                    </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                    @foreach ($aDelivery as $case)

                                                                        <tr class="" style="color:{{$color}}">

                                                                            <td><p class="">{{$case->client->name}}</p>
                                                                            </td>
                                                                            <td><p class="">{{$case->patient_name}}</p>
                                                                            </td>
                                                                            <td>
                                                                                <p class="">{{date_format(date_create($case->initDeliveryDate()),"d-M")}}</p>
                                                                            </td>
                                                                            <td>
                                                                                <p class="">{{isset($case->jobs->where('stage',8)->first()->assignedTo) ? $case->jobs->where('stage',8)->first()->assignedTo->first_name : '-'}}</p>
                                                                            </td>
                                                                            <td>
                                                                                <p class="">{{$case->unitsAmount(8)}}</p>
                                                                            </td>
                                                                            <td>

                                                                                @foreach($case->tags as $tag)
                                                                                    <i title="{{$tag->originalTagRecord->text}}" style="color:{{$tag->originalTagRecord->color}}" class="{{$tag->originalTagRecord->icon}}  fa-lg"></i>
                                                                                @endforeach
                                                                            </td>
                                                                            <td style="overflow:visible">
                                                                                <button class="btn btn-secondary dropdown-toggle"
                                                                                        type="button"
                                                                                        id="dropdownMenuButton"
                                                                                        data-toggle="dropdown"
                                                                                        aria-haspopup="true"
                                                                                        aria-expanded="false">

                                                                                </button>
                                                                                <div class="dropdown-menu"
                                                                                     aria-labelledby="dropdownMenuButton">
                                                                                    @if (Auth()->user()->is_admin || ($permissions && $permissions->contains('permission_id', 9)))
                                                                                        <a class="dropdown-item"
                                                                                           href="{{route('receive-voucher', $case->id )}}">Receive
                                                                                            Voucher</a>
                                                                                    @endif
                                                                                    @if($case->jobs->where('stage',8)->first()->assignee == Auth()->user()->id)
                                                                                        <a class="dropdown-item"
                                                                                           href="{{route('finish-case',['caseId'=> $case->id,'stage'=>8] )}}">Complete</a>
                                                                                    @endif
                                                                                    @if(Auth()->user()->is_admin || ($permissions && ($permissions->contains('permission_id', 102))))
                                                                                        <a class="dropdown-item"
                                                                                           href="{{route('edit-case-view',$case->id)}}">Edit
                                                                                            case</a>
                                                                                    @endif
                                                                                    <a class="dropdown-item"
                                                                                       href="{{route('view-case', ['id' => $case->id, 'stage' =>8])}}">View
                                                                                        case</a>
                                                                                        <a class="dropdown-item" href="{{route('view-voucher',$case->id)}}"><i class="fas fa-print"></i> View voucher</a>
                                                                                </div>
                                                                            </td>
                                                                        </tr>


                                                                    @endforeach
                                                                    </tbody>
                                                                </table>


                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>

                                            </div>
                                            <div class="tab-pane bg-white home-text  {{isset($_COOKIE['activeInner8']) && $_COOKIE['activeInner8'] == '#tabDeli2' ? '  active show  ' : ''  }} p-4"
                                                 id="tabDeli2">
                                                <div class="row">
                                                    <div class="col-lg-12 col-sm-12 stuffContainer">

                                                        <div class="card bg-white m-b-30 widthSetter">
                                                            <div class="card-body color-table">
                                                                <div class="card-title border-b mb-4">
                                                                    <h5 style="color:indianred"><b>Waiting Cases</b>
                                                                    </h5>
                                                                </div>
                                                                <table class="table display responsive"
                                                                       style="width:100%">
                                                                    <thead>
                                                                    <tr>

                                                                        <th>Doctor</th>
                                                                        <th>Patient</th>
                                                                        <th>Delivery Date</th>
                                                                        <th>#</th>
                                                                <th>Tags</th>
                                                                        <th></th>
                                                                    </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                    @foreach ($wDelivery as $case)

                                                                        <tr class="" style="color:{{$color}}">

                                                                            <td><p class="">{{$case->client->name}}</p>
                                                                            </td>
                                                                            <td><p class="">{{$case->patient_name}}</p>
                                                                            </td>
                                                                            <td>
                                                                                <p class="">{{date_format(date_create($case->initDeliveryDate()),"d-M")}}</p>
                                                                            </td>
                                                                            <td>
                                                                                <p class="">{{$case->unitsAmount(8)}}</p>
                                                                            </td>
                                                                            <td>

                                                                                @foreach($case->tags as $tag)
                                                                                    <i title="{{$tag->originalTagRecord->text}}" style="color:{{$tag->originalTagRecord->color}}" class="{{$tag->originalTagRecord->icon}}  fa-lg"></i>
                                                                                @endforeach
                                                                            </td>
                                                                            <td style="overflow:visible">
                                                                                <button class="btn btn-secondary dropdown-toggle"
                                                                                        type="button"
                                                                                        id="dropdownMenuButton"
                                                                                        data-toggle="dropdown"
                                                                                        aria-haspopup="true"
                                                                                        aria-expanded="false">

                                                                                </button>
                                                                                <div class="dropdown-menu"
                                                                                     aria-labelledby="dropdownMenuButton">

                                                                                    @if(Auth()->user()->is_admin || ($permissions && ($permissions->contains('permission_id', 9))))
                                                                                        @if($case->jobs[0]->assignee == null)
                                                                                            <a data-toggle="modal"
                                                                                               data-target="#myModal{{$case->id}} "
                                                                                               class="dropdown-item">
                                                                                                Assign to.. </a>
                                                                                        @else
                                                                                            <a data-toggle="modal"
                                                                                               data-target="#myModal{{$case->id}} "
                                                                                               class="dropdown-item">
                                                                                                Re-Assign.. </a>
                                                                                        @endif
                                                                                    @endif
                                                                                    @if(Auth()->user()->is_admin || ($permissions && $permissions->contains('permission_id', 8)))
                                                                                        <a class="dropdown-item"
                                                                                           href="{{route('delivery-accept',$case->id)}}">Take </a>
                                                                                    @endif
                                                                                    <a class="dropdown-item"
                                                                                       href="{{route('view-case', ['id' => $case->id, 'stage' =>8])}}">View
                                                                                        case</a>
                                                                                    @if(Auth()->user()->is_admin || ($permissions && ($permissions->contains('permission_id', 102))))
                                                                                        <a class="dropdown-item"
                                                                                           href="{{route('edit-case-view',$case->id)}}">Edit
                                                                                            case</a>
                                                                                    @endif
                                                                                        <a class="dropdown-item" href="{{route('view-voucher',$case->id)}}"><i class="fas fa-print"></i> View voucher</a>

                                                                                </div>
                                                                            </td>
                                                                        </tr>
                                                                        <div class="modal" tabindex="-1" role="dialog"
                                                                             id="myModal{{$case->id}}">
                                                                            <form action="{{route('assign-to-delivery-person')}}"
                                                                                  method="POST">
                                                                                @csrf
                                                                                <input type="hidden" name="case_id"
                                                                                       value="{{$case->id}}">
                                                                                <div class="modal-dialog"
                                                                                     role="document">
                                                                                    <div class="modal-content">
                                                                                        <div class="modal-header">
                                                                                            <h5 class="modal-title">
                                                                                                Sending case to
                                                                                                delivery</h5>
                                                                                            <button type="button"
                                                                                                    class="close"
                                                                                                    data-dismiss="modal"
                                                                                                    aria-label="Close">
                                                                                                <span aria-hidden="true">&times;</span>
                                                                                            </button>
                                                                                        </div>
                                                                                        <div class="modal-body">

                                                                                            <div>
                                                                                                <label>Delivery
                                                                                                    Driver:</label>

                                                                                                <div class="kt-form__control">
                                                                                                    <select class="form-control"
                                                                                                            id="driver"
                                                                                                            name="driver_user">
                                                                                                        @foreach($drivers as $driver)
                                                                                                            <option value="{{$driver->id}}">{{$driver->first_name . ' ' . $driver->last_name}}</option>
                                                                                                        @endforeach
                                                                                                    </select>
                                                                                                </div>
                                                                                                <br/>

                                                                                            </div>

                                                                                        </div>
                                                                                        <div class="modal-footer">
                                                                                            <button type="submit"
                                                                                                    class="btn btn-primary">
                                                                                                Send
                                                                                            </button>
                                                                                            <button type="button"
                                                                                                    class="btn btn-secondary"
                                                                                                    data-dismiss="modal">
                                                                                                Close
                                                                                            </button>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </form>
                                                                        </div>

                                                                    @endforeach

                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@push('js')
    <script src="//cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>

    <script>
        $('.markDesignCaseAsComplete').click(function (event) {
            // Do something before following the link

            // Get url from the <a> href attribute
            //var url = $(this).attr('href');

            //var c = $(this).attr('id');
            //alert(c);

            // Prevent default action (e.g. following the link)
            //event.preventDefault();
        });

    </script>

    <script src="//cdn.jsdelivr.net/npm/chart.js@3.6.1/dist/chart.min.js"></script>
    <script>
        $(document).ready(function () {
        });


    </script>
    <script>
        //const doughnetChartObj = document.getElementById('doughnutChart').getContext('2d');
       /* var doughnetChart = new Chart(doughnetChartObj, {
            type: "doughnut",
            data: {},
            options: {}
        });
        const ctx = document.getElementById('barsChart').getContext('2d');
        const barChart = new Chart(ctx, { type: "bar",
            data: {},
            options: {}
        });*/
        function innerTabChanged(element) {
            var id = $(element).attr('href');
            setCookie('activeInner' + stage, id, 356);
        }
        function tabChanged(element) {
            var id = $(element).attr('href');
            setCookie('activeOuterTab', id, 356);
        }
        $(document).ready(function () {
           // setCharts({{$activeTabIdForCharts}});
            var isMobile = false; //initiate as false
            // device detection
            if (/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|ipad|iris|kindle|Android|Silk|lge |maemo|midp|mmp|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows (ce|phone)|xda|xiino/i.test(navigator.userAgent)
                || /1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i.test(navigator.userAgent.substr(0, 4))) {
                isMobile = true;
            }
            if (isMobile)
                $('table.display').DataTable({
                    "scrollX": true,
                    "pageLength": 25,
                    "searching": false,
                    "lengthChange": false,
                    responsive: false,
                });
            else
                $('table.display').DataTable({
                    "scrollX": false,
                    "pageLength": 25,
                    "searching": false,
                    "lengthChange": false,

                    responsive: true,
                });
        });

        function setCharts (stageId){

            var arr = <?php echo json_encode($waitingActiveCompleted);?>;
            var completedCases = <?php echo json_encode($completedCasesInLast7Days);?>;
            const doughnetChartData = {
                labels: [
                    'Waiting',
                    'Active',
                    'Completed'
                ],
                datasets: [{
                    label: 'Cases',
                    data: [arr[stageId][1], arr[stageId][2], arr[stageId][3]],
                    backgroundColor: [
                        'rgb(255, 99, 132)',
                        'rgb(54, 162, 235)',
                        'rgb(255, 205, 86)'
                    ],
                    hoverOffset: 4
                }]
            };
            console.log(arr[stageId][0] + ' = ' + arr[stageId][1]+ ' - '+  arr[stageId][2]+ ' - '+   arr[stageId][3]);

                const barChartData ={
                    labels: {!! json_encode($last7Days) !!},
                    datasets: [{
                        label: '# Of Completed Cases',
                        data: [completedCases[stageId][0],completedCases[stageId][1],completedCases[stageId][2],
                            completedCases[stageId][3],completedCases[stageId][4],
                            completedCases[stageId][5],completedCases[stageId][6],
                            completedCases[stageId][7],] ,
                        backgroundColor: [
                            'rgba(255, 99, 132, 0.2)',
                            'rgba(54, 162, 235, 0.2)',
                            'rgba(255, 206, 86, 0.2)',
                            'rgba(75, 192, 192, 0.2)',
                            'rgba(153, 102, 255, 0.2)',
                            'rgba(255, 159, 64, 0.2)'
                        ],
                        borderColor: [
                            'rgba(255, 99, 132, 1)',
                            'rgba(54, 162, 235, 1)',
                            'rgba(255, 206, 86, 1)',
                            'rgba(75, 192, 192, 1)',
                            'rgba(153, 102, 255, 1)',
                            'rgba(255, 159, 64, 1)'
                        ],
                        borderWidth: 1
                    }]
                    }

            if(doughnetChart != null)
            {
                doughnetChart.data = doughnetChartData;
                doughnetChart.update();
                console.log("updated")
            }
            else{

            }
            if(barChart != null)
            {
                barChart.data = barChartData;
                barChart.update();
                console.log("updated bar chart")
            }
            else{

            }

        }
    </script>
@endpush