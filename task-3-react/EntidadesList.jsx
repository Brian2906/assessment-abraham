// Componente EntidadesList - Tarea 3 React
// Muestra una lista de entidades con filtros por estado: Todos, Activos e Inactivos
// Los datos vienen de entidades.json y los estilos de EntidadesList.css

import { useState, useEffect } from 'react'; // Hooks de React: useState para guardar datos, useEffect para cargar al inicio
import entidadesData from './entidades.json'; // Datos de las entidades, es un archivo JSON local
import './EntidadesList.css'; // Estilos de este componente

function EntidadesList() {
  // Estado 1: lista completa de entidades, empieza vacía
  const [entidades, setEntidades] = useState([]);
  // Estado 2: filtro actual, empieza en 'todos' para mostrar todo
  const [filtro, setFiltro] = useState('todos');

  // useEffect se ejecuta una sola vez al cargar el componente
  // Aquí cargamos los datos del JSON en el estado
  useEffect(() => {
    setEntidades(entidadesData);
  }, []);

  // Filtrado de entidades según el filtro seleccionado
  // Si es 'todos' muestra todo, si no solo las que coinciden con el estado
  const filtradas = entidades.filter((e) => {
    if (filtro === 'todos') return true;
    return e.estado === filtro;
  });

  // Lo que se muestra en pantalla
  return (
    <div className="container">
      <h1>Lista de Entidades</h1>

      {/* Botones para cambiar el filtro */}
      <div className="filtros">
        {/* Botón Todos, se marca con 'active' si el filtro es 'todos' */}
        <button className={filtro === 'todos' ? 'active' : ''} onClick={() => setFiltro('todos')}>
          Todos
        </button>
        {/* Botón Activos, muestra solo las entidades activas */}
        <button className={filtro === 'activo' ? 'active' : ''} onClick={() => setFiltro('activo')}>
          Activos
        </button>
        {/* Botón Inactivos, muestra solo las entidades inactivas */}
        <button className={filtro === 'inactivo' ? 'active' : ''} onClick={() => setFiltro('inactivo')}>
          Inactivos
        </button>
      </div>

      {/* Muestra cuántas entidades hay con el filtro actual */}
      <p>Total: {filtradas.length} entidades</p>

      {/* Lista de tarjetas, una por cada entidad filtrada */}
      <div className="lista">
        {filtradas.map((entidad) => (
          // key es obligatorio en React para identificar cada tarjeta, usamos el id
          // className cambia según el estado para pintar la línea verde o roja
          <div key={entidad.id} className={`card ${entidad.estado}`}>
            <h3>{entidad.nombre}</h3>
            {/* Si no tiene descripción muestra 'Sin descripción' */}
            <p>{entidad.descripcion || 'Sin descripción'}</p>
            <span>Estado: {entidad.estado}</span>
            <small>{entidad.fecha_creacion}</small>
          </div>
        ))}
      </div>

      {/* Si no hay resultados con ese filtro, muestra este mensaje */}
      {filtradas.length === 0 && <p>No hay entidades para este filtro.</p>}
    </div>
  );
}

// Se exporta para poder usarlo en App.jsx
export default EntidadesList;
