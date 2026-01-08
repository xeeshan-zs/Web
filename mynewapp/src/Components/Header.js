/*import React from 'react';



const Header=()=>{
    return(

        <>
        <h1>Its a Header</h1>
        </>
    )

}

export default Header;*/

import React from 'react';
import 'bootstrap/dist/css/bootstrap.css';



const Header = () => {
    return (

        <>
            <nav classNameName="navbar navbar-expand-lg 
            navbar-dark bg-dark px-3">
                <a classNameName="navbar-brand" href="#">
                 React_Website </a>
                <button classNameName="navbar-toggler" 
                type="button" data-toggle="collapse" 
                data-target="#navbarSupportedContent" 
                aria-controls="navbarSupportedContent" 
                aria-expanded="false" 
                aria-label="Toggle navigation">
                    <span classNameName="navbar-toggler-icon">
                    </span>
                </button>

                <div classNameName="collapse navbar-collapse" 
                id="navbarSupportedContent">
                    <ul classNameName="navbar-nav mr-auto">
                        <li classNameName="nav-item active">
                            <a classNameName="nav-link" href="#">Home 
                                <span classNameName="sr-only"></span></a>
                        </li>
                        <li classNameName="nav-item">
                            <a classNameName="nav-link" href="#">About</a>
                        </li>

                        <li classNameName="nav-item">
                            <a classNameName="nav-link" href="#">Contact</a>
                        </li>


                        <li classNameName="nav-item">
                            <a classNameName="nav-link" href="#">Services</a>
                        </li>

                        <li classNameName="nav-item">
                            <a classNameName="nav-link" href="#">Policy</a>
                        </li>


                    </ul>

                </div>
            </nav>
        </>
    )
}

export default Header;