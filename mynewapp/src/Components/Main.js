/*import React from 'react';



const Main=()=>{
    return(

        <>
        <h1>Its a Main</h1>
        </>
    )

}

export default Main;*/

import React from 'react';



const Main = () => {
    return (

        <>
            <div class="jumbotron jumbotron-fluid text-center mt-3">
                <div class="container">
                    <h1 class="display-4">hello welcome to this website!</h1>
                    <p class="lead">This is a modified jumbotron that 
                        occupies the entire horizontal space 
                        of its parent.</p>
                </div>
            </div>









            <div className="containermy-5">
                <div className="row">
                    <div className="col-lg-3">

                        <div className="card">
    <img className="card-img-top" 
    src="https://images.pexels.com/photos/462402/
    pexels-photo-462402.jpeg?auto=compress&cs=tinysrgb&w=600" 
    alt="Card image cap" />
                            <div className="card-body">
                                <h5 className="card-title">Flower 1</h5>
                                <p className="card-text">
                                    Some quick example text to build on 
                                    the card title and make up the bulk 
                                    of the card's content.</p>
                                <a href="#" className="btn btn-primary">
                                    Click It</a>
                            </div>
                        </div>

                    </div>




                    <div className="col-lg-3">

                        <div className="card">
                            <img className="card-img-top" 
                            src="https://images.pexels.com/photos/
                            462402/pexels-photo-462402.jpeg?
                            auto=compress&cs=tinysrgb&w=600" 
                            alt="Card image cap" />
                            <div className="card-body">
                                <h5 className="card-title">Flower 1</h5>
                                <p className="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                                <a href="#" className="btn btn-primary">Click It</a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </>
    )
}

export default Main;