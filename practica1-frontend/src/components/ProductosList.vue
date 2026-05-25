<script setup>
import { ref, onMounted } from 'vue'
import { getProductos, deleteProducto } from '../services/productoService'
import ProductoForm from './ProductoForm.vue' // Importamos el formulario

const productos = ref([])
const productoSeleccionado = ref(null) // Guardará el producto a editar

const cargarProductos = async () => {
  try {
    const response = await getProductos()
    productos.value = response.data
  } catch (error) {
    console.error('Error al cargar los productos:', error)
  }
}

const eliminar = async (id) => {
  if (confirm('¿Estás seguro de eliminar este producto?')) {
    try {
      await deleteProducto(id)
      cargarProductos() // Recarga la lista
    } catch (error) {
      alert('Hubo un error al eliminar el producto.')
      console.error(error)
    }
  }
}

// Función que se activa al darle clic a Editar en la tabla
const editar = (producto) => {
  productoSeleccionado.value = producto
}

onMounted(() => {
  cargarProductos()
})
</script>

<template>
  <div class="contenedor">
    <ProductoForm 
      :productoEdit="productoSeleccionado" 
      @guardado="cargarProductos"
      @cancelar="productoSeleccionado = null"
    />

    <h2>Catálogo de Productos</h2>
    <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; text-align: left;">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Descripción</th>
          <th>Precio</th>
          <th>Stock</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="producto in productos" :key="producto.id">
          <td>{{ producto.id }}</td>
          <td>{{ producto.nombre }}</td>
          <td>{{ producto.descripcion }}</td>
          <td>${{ producto.precio }}</td>
          <td>{{ producto.stock }}</td>
          <td>
            <button @click="editar(producto)">Editar</button>
            <button @click="eliminar(producto.id)" style="color: red; margin-left: 5px;">Eliminar</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>