import { useState, useEffect } from 'react';
import entidadesData from './entidades.json';
import './EntidadesList.css';

function EntidadesList() {
  const [entidades, setEntidades] = useState([]);
  const [filtro, setFiltro] = useState('todos');

  useEffect(() => {
    setEntidades(entidadesData);
  }, []);

  const filtradas = entidades.filter((e) => {
    if (filtro === 'todos') return true;
    return e.estado === filtro;
  });

  return (
    <div className="container">
      <h1>Lista de Entidades</h1>

      <div className="filtros">
        <button className={filtro === 'todos' ? 'active' : ''} onClick={() => setFiltro('todos')}>
          Todos
        </button>
        <button className={filtro === 'activo' ? 'active' : ''} onClick={() => setFiltro('activo')}>
          Activos
        </button>
        <button className={filtro === 'inactivo' ? 'active' : ''} onClick={() => setFiltro('inactivo')}>
          Inactivos
        </button>
      </div>

      <p>Total: {filtradas.length} entidades</p>

      <div className="lista">
        {filtradas.map((entidad) => (
          <div key={entidad.id} className={`card ${entidad.estado}`}>
            <h3>{entidad.nombre}</h3>
            <p>{entidad.descripcion || 'Sin descripción'}</p>
            <span>Estado: {entidad.estado}</span>
            <small>{entidad.fecha_creacion}</small>
          </div>
        ))}
      </div>

      {filtradas.length === 0 && <p>No hay entidades para este filtro.</p>}
    </div>
  );
}

export default EntidadesList;
