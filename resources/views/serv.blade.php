@extends('layouts.main')
@section('content')

<?php

function truncate($string, $limit, $break = " ", $pad = "...") {
                    // Return with no change if string is shorter than $limit
                    if (strlen($string) <= $limit) return $string;
                
                    // Check if $break is present between $limit and the end of the string
                    if (false !== ($breakpoint = strpos($string, $break, $limit))) {
                        if ($breakpoint < strlen($string) - 1) {
                            $string = substr($string, 0, $breakpoint) . $pad;
                        }
                    }
                    
                    return $string;
                }
$id=request()->id;

$solution=App\Models\solutions::where('id',$id)->first();
?>
<div class="home4-services-section">
        <div class="container-xl container-fluid">
            
            <div class="row g-4 justify-content-center">

 <div class="col-lg-12 col-md-6 col-sm-10 wow animate fadeInUp" data-wow-delay="200ms"
                    data-wow-duration="1500ms">
                    <div class="single-service-card magnetic-item">
                       <div class="icon">
                            <img src="{{ asset('assets/'.$solution->image) }}">
                        </div>
                        <div class="services-content">
                            <h3><a href="">{{$solution->title}}</a></h3>
                            <p>{{ $solution->description }}</p>
                            
                        </div>
                    </div>
                </div>
                
                </div>
                </div>
                </div>

@endsection