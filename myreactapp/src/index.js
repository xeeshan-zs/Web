/* FIRST PRORAM
import React from 'react';
import ReactDOM  from "react-dom";
ReactDOM.render( 


<h1> Hello World! </h1>,     
 document.getElementById('root'));   
 */

/*Comment-------------------------------------------------------------------------------------------------------------------------------------------------------------------
-root from index.html
-Render is the technique that can redirect a page with the help of function render().in render we have to methods what to display and where to display
in this we will display hello world here h1 is not html tag its JSX Java script syntax javascript extention 
------------------------------------------------------------------------------------------------------------------------------------------------------------------- */

/*JSX Element Program 

import React from "react";
import ReactDOM  from "react-dom";
ReactDOM.render(
    <>
    <h1>Shopping items</h1>
    <p>Display five shoping items in a ordered list </p> 
    <ol>
        <li>Green Tea</li>
        <li>Tea</li>
        <li>Rice</li>
        <li>Vegetables</li>
        <li>Fruits</li>
    </ol>
    <ol>
        <li>Oil</li>
        <li>Sugar</li>
        <li>Chicken</li>
        <li>Meat</li>
        <li>Fish</li>
    </ol>
    
    </>,
     document.getElementById('root')); */

/* JSX Expressions 
import React from "react";
import ReactDOM  from "react-dom";

let myname="Shagufta Munir";
let expression="JSX Expression";
ReactDOM.render(
    <>
    <h1>Hi my name is {myname} and its an introduction to {expression} </h1>
    <p>{Math.random()*100}</p>
    <p>{Math.floor(Math.random()*100)}</p>
    <p>{10*10}</p>
    
    </>,
     document.getElementById('root')); */

/*JSX Attributes 
import React from "react";
import ReactDOM  from "react-dom";


ReactDOM.render(
    <>
    <a href="#" target="_blank" title="link">www.google.com </a>
    <img src="https://source.unsplash.com/user/erondu/600x900" alt=""></img>
    
    
    </>,
     document.getElementById('root')); */

/*JSX Expression Practice Program 
import React from "react";
import ReactDOM  from "react-dom";
let myname="Shagufta Munir";
let place="Lahore,Pakistan";
let image="https://source.unsplash.com/user/erondu/600x900";
let time=new Date().toDateString();
let newtime=new Date().toLocaleTimeString();
ReactDOM.render(
    <>
    <h2>My name is {myname}</h2>
    <h2>I lived in {place}</h2>
    <img scr={image} alt="image"></img>
    <h1>{Math.random()*100}</h1>
    <h1>{time}</h1>
    <h1>{newtime}</h1>
    </>,
     document.getElementById('root')); */

/*Template Literals:
import React from "react";
import ReactDOM  from "react-dom";
let myname="Shagufta_Munir";
let place="Lahore,Pakistan";
let image="https://source.unsplash.com/user/erondu/600x900";
let time=new Date().toDateString();
let newtime=new Date().toLocaleTimeString();
ReactDOM.render(
    <>
    <h2>{`My name is ${myname}`}</h2>
    <h2>{`I lived in ${place}`}</h2>
    <img scr={`${image} `}alt="image"></img>
    <h1>{`${Math.random()*100}`}</h1>
    <h1>{`${time}`}</h1>
    <h1>{`${newtime}`}</h1>
    </>,
     document.getElementById('root')); */

//CSS in React
//In react we will have a seprate file for css but first we will learn how to create it
import React from "react";
import ReactDOM  from "react-dom";
//in react whatever styling we are giving that is an OBJECT for this first of all I will create a variable
//to make it a variable we will close them with curly brackets and give them the key values
//internal Css


/*const styling={
color:'pink',
backgroundColor:'purple',
textTransform:'capitalize',
padding:'2px'

}*/

//Inline Css
ReactDOM.render(
    <h1 style={{color:'pink',
    backgroundColor:'purple',
    textTransform:'capitalize',
    padding:'2px'}}>Inline & Internal Styling</h1>
    ,document.getElementById('root')
);
// how to import csss:




