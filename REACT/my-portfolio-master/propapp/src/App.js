import React from 'react';
import Props from './Props';
import data from './Data';


const App =()=> {
  return(
    <>
    <div className="container my-5">
<div className='row'>


<Props
imgscr={data[0].imgscr}  //"https://images.pexels.com/photos/462402/pexels-photo-462402.jpeg?auto=compress&cs=tinysrgb&w=400"
title={data[0].title}   //"Flower 1"
text={data[0].text}    //"Sample 01"
btn={data[0].btn}     //"Click It"

/>
<Props
imgscr= {data[1].imgscr}  //"https://images.pexels.com/photos/462402/pexels-photo-462402.jpeg?auto=compress&cs=tinysrgb&w=400"
title={data[1].title}    //"Flower 2"
text= {data[1].text}    //"Sample 02"
btn=  {data[1].btn}    //"Read More"
/>
<Props
imgscr={data[2].imgscr}                    //"https://images.pexels.com/photos/462402/pexels-photo-462402.jpeg?auto=compress&cs=tinysrgb&w=400"
title= {data[2].title}                      //"Flower 3"
text= {data[2].text}                      //"Sample 03"
btn= {data[2].btn}                     //"Click It"


/>

<Props
imgscr=  {data[3].imgscr}     //"https://images.pexels.com/photos/462402/pexels-photo-462402.jpeg?auto=compress&cs=tinysrgb&w=400"
title=  {data[3].title}      //"Flower 4"
text=   {data[3].text}        //"Sample 04"
btn=   {data[3].btn}   //"Read More"                  //"Click It"



/>

</div>

    </div>
    
  


    </>
  )
}
export default App;