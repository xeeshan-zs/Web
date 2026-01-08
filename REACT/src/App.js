
import React from "react";
import Counter from "./Counter";
import NameForm from "./NameForm";
import Clock from "./Clock";

function App() {
  return (
    <div style={{ textAlign: "center", marginTop: "50px" }}>
      <h1>Simple React Hooks Project</h1>

      <Clock />
      <hr />
      <Counter />
      <hr />
      <NameForm />
    </div>
  );
}
export default App;
