/*import React, { useState } from "react";
import 'bootstrap/dist/css/bootstrap.css';
let myname="Shagufta_Munir"

const changeName=()=> {
  myname="Shagufta Munir";
  console.log(myname); before hooks
  setmynames('shagufta.munir@numl');
}

const App=()=>{
  //hooks
  const [mynames,setmynames]= useState('Shagufta Munir');
//console.log(useState);
const changeName=()=> {
  setmynames('shagufta.munir@numl');
}

return(
<>
<div className="container my-5">
  <h1>{mynames}</h1>
  <button className="btn btn-success" onClick={changeName}> Click It </button>
</div>
  
</>

)}
export default App; */

import React, { useState } from "react";
import 'bootstrap/dist/css/bootstrap.css';
import './index.css';

const App=()=>{
  const[numbers,setnumbers]=useState(0);
  const increment=()=>{
setnumbers(numbers + 2    );

  }
  
return(
<>

<div className="container my-5">
  <div className="text-center">
    <h1 class="text-light">{numbers}</h1>
    <button className="btn btn-success btn-lg" onClick={increment}>
      Click to increment</button>



  </div>






</div>
  
</>

)}
export default App; 
