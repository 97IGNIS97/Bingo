<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Bingo PRO Letras y Números</title>

<style>
body{background:#111;color:#fff;font-family:Arial;margin:0}
header{background:#222;padding:10px;display:flex;gap:8px;flex-wrap:wrap}
input,button{padding:6px;font-size:14px}
#tablas{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:10px;padding:10px}
.tabla{background:#1e1e1e;border-radius:6px;padding:6px;border:2px solid #333}
.tabla.bingo{border:3px solid gold}
.grid{display:grid;grid-template-columns:repeat(5,1fr);gap:3px}
.celda{background:#333;text-align:center;padding:8px;border-radius:4px}
.celda.marcada{background:#00aa55}
.free{background:#555}
.estado{text-align:center;font-size:13px;margin-top:6px}
.form{background:#222;padding:10px}
.form-grid{display:grid;grid-template-columns:repeat(5,1fr);gap:4px}
.form-grid input{text-align:center}
.nombre{width:150px;margin-left:70px;border-radius:4px;margin-bottom:4px;text-align:center}


</style>
</head>

<body>

<header>
  <button onclick="mostrarForm()">➕ Agregar cartón</button>

  <input type="number" id="num" placeholder="Número cantado">
  <button onclick="marcarNumero()">🔢 Marcar</button>

  <input type="text" id="letra" placeholder="Letra A-Z" maxlength="1"
    style="text-transform:uppercase;width:70px">
  <button onclick="cantarLetra()">🔤 Cantar letra</button>

  <button onclick="limpiarTodo()">🧹 Limpiar todo</button>

  <button onclick="reiniciarLetras()">🔄 Reiniciar letras</button>


</header>

<div id="form" class="form" style="display:none">
  <h3>Crear cartón</h3>
  <input id="nombreNuevo" placeholder="Nombre del cartón">
  <div class="form-grid" id="inputs"></div>
  <button onclick="guardarTabla()">💾 Guardar</button>
</div>

<div id="tablas"></div>

<script>
/* ===== STORAGE ===== */
let tablas = JSON.parse(localStorage.getItem("tablasBingo")) || [];
let numeros = JSON.parse(localStorage.getItem("numerosBingo")) || [];

function guardarStorage(){
  localStorage.setItem("tablasBingo", JSON.stringify(tablas));
  localStorage.setItem("numerosBingo", JSON.stringify(numeros));
}

/* ===== PATRONES A-Z ===== */

const PATRONES = {
A:[[0,1],[0,2],[0,3],[1,0],[1,4],[2,0],[2,1],[2,2],[2,3],[2,4],[3,0],[3,4],[4,0],[4,4]],

B:[[0,0],[0,1],[0,2],[1,0],[1,3],[2,0],[2,1],[2,2],[3,0],[3,3],[4,0],[4,1],[4,2]],

C:[[0,1],[0,2],[0,3],[1,0],[2,0],[3,0],[4,1],[4,2],[4,3]],

D:[[0,0],[0,1],[0,2],[1,0],[1,3],[2,0],[2,3],[3,0],[3,3],[4,0],[4,1],[4,2]],

E:[[0,0],[0,1],[0,2],[0,3],[0,4],[2,0],[2,1],[2,2],[4,0],[4,1],[4,2],[4,3],[4,4]],

F:[[0,0],[0,1],[0,2],[0,3],[0,4],[2,0],[2,1],[2,2],[3,0],[4,0]],

G:[[0,1],[0,2],[0,3],[1,0],[2,0],[2,3],[3,0],[3,3],[4,1],[4,2],[4,3]],

H:[[0,0],[0,4],[1,0],[1,4],[2,0],[2,1],[2,2],[2,3],[2,4],[3,0],[3,4],[4,0],[4,4]],

I:[[0,1],[0,2],[0,3],[1,2],[2,2],[3,2],[4,1],[4,2],[4,3]],

J:[[0,2],[0,3],[0,4],[1,3],[2,3],[3,0],[3,3],[4,1],[4,2]],

K:[[0,0],[0,4],[1,0],[1,3],[2,0],[2,2],[3,0],[3,3],[4,0],[4,4]],

L:[[0,0],[1,0],[2,0],[3,0],[4,0],[4,1],[4,2],[4,3],[4,4]],

M:[[0,0],[0,4],[1,0],[1,1],[1,3],[1,4],[2,0],[2,2],[2,4],[3,0],[3,4],[4,0],[4,4]],

N:[[0,0],[0,4],[1,0],[1,1],[1,4],[2,0],[2,2],[2,4],[3,0],[3,3],[3,4],[4,0],[4,4]],

O:[[0,1],[0,2],[0,3],[1,0],[1,4],[2,0],[2,4],[3,0],[3,4],[4,1],[4,2],[4,3]],

P:[[0,0],[0,1],[0,2],[1,0],[1,3],[2,0],[2,1],[2,2],[3,0],[4,0]],

Q:[[0,1],[0,2],[0,3],[1,0],[1,4],[2,0],[2,4],[3,0],[3,3],[4,1],[4,2],[4,4]],

R:[[0,0],[0,1],[0,2],[1,0],[1,3],[2,0],[2,1],[2,2],[3,0],[3,3],[4,0],[4,4]],

S:[[0,1],[0,2],[0,3],[1,0],[2,1],[2,2],[2,3],[3,4],[4,1],[4,2],[4,3]],

T:[[0,0],[0,1],[0,2],[0,3],[0,4],[1,2],[2,2],[3,2],[4,2]],

U:[[0,0],[0,4],[1,0],[1,4],[2,0],[2,4],[3,0],[3,4],[4,1],[4,2],[4,3]],

V:[[0,0],[0,4],[1,1],[1,3],[2,2],[3,2],[4,2]],

W:[[0,0],[0,4],[1,0],[1,4],[2,0],[2,2],[2,4],[3,0],[3,4],[4,1],[4,3]],

X:[[0,0],[0,4],[1,1],[1,3],[2,2],[3,1],[3,3],[4,0],[4,4]],

Y:[[0,0],[0,4],[1,1],[1,3],[2,2],[3,2],[4,2]],

Z:[[0,0],[0,1],[0,2],[0,3],[0,4],[1,3],[2,2],[3,1],[4,0],[4,1],[4,2],[4,3],[4,4]]


};

/* ===== FORM ===== */
function mostrarForm(){
  const cont=document.getElementById("inputs");
  cont.innerHTML="";
  for(let i=0;i<25;i++){
    cont.innerHTML+= i===12
      ? `<input value="FREE" disabled>`
      : `<input type="number">`;
  }
  document.getElementById("form").style.display="block";
}

function guardarTabla(){
  const nombre=document.getElementById("nombreNuevo").value || "Sin nombre";
  const inputs=[...document.querySelectorAll("#inputs input")];
  let grid=[], marcas=[];
  for(let i=0;i<5;i++){
    grid[i]=[]; marcas[i]=[];
    for(let j=0;j<5;j++){
      let idx=i*5+j;
      let val=inputs[idx].value;
      if(!val && idx!==12) return alert("Completa todos los números");
      grid[i][j]=(idx===12?"FREE":parseInt(val));
      marcas[i][j]=(idx===12);
    }
  }
  tablas.push({
    id:Date.now(),
    nombre,
    grid,
    marcas,
    letrasGanadas:[]
  });
  guardarStorage();
  document.getElementById("form").style.display="none";
  render();
}

/* ===== MARCAR NUMEROS ===== */
function marcarNumero(){
  let num=parseInt(document.getElementById("num").value);
  if(!num || numeros.includes(num)) return;
  numeros.push(num);
  tablas.forEach(t=>{
    t.grid.forEach((f,i)=>{
      f.forEach((v,j)=>{
        if(v===num) t.marcas[i][j]=true;
      });
    });
  });
  guardarStorage();
  render();
}

/* ===== CANTAR LETRA ===== */
function cantarLetra(){
  let letra=document.getElementById("letra").value.toUpperCase();
  if(!PATRONES[letra]) return alert("Letra no válida");

  tablas.forEach(tabla=>{
    let gana=PATRONES[letra].every(([r,c])=>tabla.marcas[r][c]);
    if(gana){
      tabla.letrasGanadas.push(letra);
      alert(`🎉 BINGO\nCartón: ${tabla.nombre}\nLetra: ${letra}`);
    }
  });
  guardarStorage();
  render();
}

/* ===== RENDER ===== */
function render(){
  const c=document.getElementById("tablas");
  c.innerHTML="";
  tablas.forEach(t=>{
    const d=document.createElement("div");
    d.className="tabla"+(t.letrasGanadas.length?" bingo":"");
    d.innerHTML=`
      <input class="nombre" value="${t.nombre}"
        onchange="t.nombre=this.value;guardarStorage()">
      <div class="grid">
        ${t.grid.flat().map((v,i)=>{
          let r=Math.floor(i/5),c=i%5;
          let cl="celda";
          if(t.marcas[r][c]) cl+=" marcada";
          if(v==="FREE") cl+=" free";
          return `<div class="${cl}">${v}</div>`;
        }).join("")}
      </div>
      <div class="estado">
        ${t.letrasGanadas.join(" , ") || "Jugando"}
      </div>
    `;
    c.appendChild(d);
  });
}

render();
</script>
<script>
function limpiarTodo(){
  if(!confirm("⚠️ ¿Seguro que deseas borrar TODAS las tablas y reiniciar el juego?")) return;

  tablas = [];
  numeros = [];

  localStorage.removeItem("tablasBingo");
  localStorage.removeItem("numerosBingo");

  render();
}
function reiniciarLetras(){
  if(!confirm("¿Reiniciar letras ganadas de todos los cartones?")) return;

  tablas.forEach(t=>{
    t.letrasGanadas = [];
  });

  guardarStorage();
  render();
}

</script>



</body>
</html>
