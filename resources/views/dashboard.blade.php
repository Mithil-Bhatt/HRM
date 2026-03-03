@extends('layouts.app')

@section('content')


<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>



<div class="w-full max-w-[1512.8px] mx-auto bg-white rounded shadow p-6">

<livewire:dashboard/>
    
    
</div>

<script>
    $('a').hover(function(){
        $(this).css({
            'background-color':'black',
            'color':'white'
        })},
        function(){
            $(this).css({
                'background-color':'white',
                'color':'blue'
            })
        }
    );


    $('#home').hover(function(){
        $(this).css({
            'background-color':'red',
            'color':'white'
        })},
        function(){
            $(this).css({
                'background-color':'white',
                'color':'blue'
            })
        }
        
        )
</script>
@endsection
