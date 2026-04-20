import { useEffect, useState } from 'react'

function App() {
  const [count, setCount] = useState(0)
  const [lastAction, setLastAction] = useState('No action yet')

  useEffect(() => {
    document.title = `Count: ${count}`
  }, [count])

  function increase() {
    setCount((prev) => prev + 1)
    setLastAction('Incremented')
  }

  function decrease() {
    setCount((prev) => prev - 1)
    setLastAction('Decremented')
  }

  function reset() {
    setCount(0)
    setLastAction('Reset')
  }

  return (
    <main className="card">
      <h1>Simple Counter App</h1>
      <p className="subtitle">Experiment 8 - React Hooks (useState, useEffect)</p>
      <p className="count">{count}</p>
      <p className="meta">Last action: {lastAction}</p>
      <div className="row">
        <button className="inc" onClick={increase}>Increase</button>
        <button className="dec" onClick={decrease}>Decrease</button>
        <button className="reset" onClick={reset}>Reset</button>
      </div>
    </main>
  )
}

export default App
