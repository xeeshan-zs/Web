 
 @php
     $fruits =["Mango","Apples", "oranges","grapes"];
 @endphp
 
 
 
 @include('pages.header',['names'=> $fruits]) {{--to send some value we will write after header--}}
 @include("pages.footer")
 @includeIf ("pages.content") {{--use if any page is not created--}}
 
 
 
 <h1> home: First Page </h1>
    <a href="/post"> Its our post page too</a>
    <h1> Blade Template </h1>

    {{10 + 10}}

    <br><br>
     {{"<h1> Hello world </h1>"}}
    {!!"<h1> Hello world </h1>"!!}
    {!!"<script>alert('Hello bscs')  </script>"!!}

    {{--Variables--}}
@php
    $user = "numl lahore";
@endphp
{{$user}}    {{--it prints--}}

@php
    $users = ["ahsan","ali","meeram"]
@endphp
<ul>
    @foreach ( $users as $n )
    @if ($loop->first)
         <li style="color:blueviolet;">{{$n}}</li>
         @elseif ($loop->last)
         <li> {{$n}} </li>
         @endif
        @endforeach
</ul>





