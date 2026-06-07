<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>RAZONIA - MESO</title>
<link rel="icon" type="image/png" href="images/Logoumes.avif">
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;800&display=swap" rel="stylesheet">

<style>
    
    *{margin:0;padding:0;box-sizing:border-box;font-family:'Orbitron',sans-serif;}
    body{
        background:radial-gradient(circle at 20% 30%, #1a0033, #0b001a 60%, #050010);
        color:white; min-height:100vh; overflow-x: hidden;
    }

    .card{
        background:rgba(255,255,255,0.05); backdrop-filter:blur(18px);
        border:1px solid rgba(180,0,255,0.3); box-shadow:0 0 35px rgba(180,0,255,0.4);
        border-radius:25px; padding:35px; margin:40px auto; max-width:550px;
    }

    h1, h2.cyber-title {
        font-weight:800; background:linear-gradient(90deg,#d400ff,#6a00ff);
        background-clip:text; -webkit-background-clip:text; -webkit-text-fill-color:transparent;
        margin-bottom:20px;
    }

    input, select{
        width:100%; padding:12px; margin:10px 0; border-radius:12px; border:none;
        background:rgba(255,255,255,0.08); color:white; text-align: center;
        font-size: 1rem; letter-spacing: 1px;
    }
    input:focus, select:focus{ outline: 1px solid #d400ff; background:rgba(255,255,255,0.12); }

    button{
        padding:12px 22px; margin:8px; border-radius:14px; border:none;
        cursor:pointer; background:linear-gradient(90deg,#b400ff,#6a00ff);
        color:white; font-weight:bold; transition: 0.3s;
    }

    button:hover{ transform:scale(1.05); box-shadow:0 0 15px #d400ff; }
    button.locked { opacity: 0.4; pointer-events: none; filter: grayscale(1); }
    button.silver { background: linear-gradient(90deg,#c0c0c0,#808080); color: black; }
    button.gold { background: linear-gradient(90deg,#ffd700,#daa520); color: black; }
    button.outline-btn { background: transparent; border: 2px solid #d400ff; color: #d400ff; }

  
    .topbar{
        display:flex; justify-content:space-between; align-items:center;
        padding:15px 30px; background:rgba(20,0,40,0.6); backdrop-filter: blur(10px);
        border-bottom: 1px solid rgba(180,0,255,0.2);
    }

    .center{text-align:center;}
    .hidden{display:none !important;}
    .show-welcome { display:flex !important; }

   
    #boostersGlobal {
        position: fixed; right: 20px; top: 50%; transform: translateY(-50%);
        display: flex; flex-direction: column; gap: 15px; z-index: 10000;
    }

    .boosterBtn {
        width: 60px; height: 60px; border-radius: 50%; border: 2px solid rgba(255,255,255,0.3);
        color: white; font-size: 24px; display: flex; align-items: center; justify-content: center;
        cursor: pointer; position: relative; transition: 0.3s; box-shadow: 0 5px 15px rgba(0,0,0,0.5);
        background: rgba(20,0,40,0.8);
    }

    .boosterBtn.empty {
        opacity: 0.3 !important; filter: grayscale(1) !important;
        cursor: not-allowed !important; pointer-events: none;
    }

    .boosterBtn span {
        position: absolute; bottom: -5px; right: -5px; background: #ff0055;
        font-size: 12px; padding: 2px 7px; border-radius: 10px; font-weight: bold;
    }

   
    #correctModal, #loseModal, #welcomeOverlay, #victoryOverlay, #hackerOverlay, #editUserModal{
        position:fixed; top:0; left:0; width:100%; height:100%;
        background:rgba(0,0,0,0.85); display:flex; justify-content:center;
        align-items:center; z-index:9999; backdrop-filter: blur(8px);
    }

    .modalContent{
        background:rgba(20,0,40,0.95); padding:40px; border-radius:20px;
        text-align:center; box-shadow:0 0 35px #d400ff; max-width:500px;
        position: relative; border: 1px solid rgba(180,0,255,0.4);
    }

    .closeBtn {
        position: absolute; top: 15px; right: 20px;
        font-size: 28px; cursor: pointer; color: rgba(255,255,255,0.5);
        transition: 0.3s; line-height: 1;
    }
    .closeBtn:hover { color: #d400ff; transform: scale(1.2); }

   
    .titulo-legendario {
        font-size: 2.2rem; font-weight: 900; letter-spacing: 2px;
        background: linear-gradient(90deg, #00ffff, #ffd700, #ff00ff);
        background-size: 200% auto; background-clip: text;
        -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        animation: brilloTexto 4s linear infinite; margin-bottom: 20px;
    }
    .insignia-final {
        font-size: 7.5rem; margin: 18px 0 24px;
        line-height: 1;
        animation: flotarTrofeo 3s ease-in-out infinite, pulsoTrofeo 1.8s ease-in-out infinite;
        filter: drop-shadow(0 0 24px #ffd700);
    }
    @keyframes brilloTexto { 0% { background-position: 0% center; } 50% { background-position: 100% center; } 100% { background-position: 0% center; } }
    @keyframes flotarTrofeo { 0%, 100% { transform: translateY(0) rotate(0deg); } 50% { transform: translateY(-15px) rotate(5deg); } }
    @keyframes pulsoTrofeo { 0%, 100% { filter: drop-shadow(0 0 20px #ffd700) drop-shadow(0 0 6px #fff2a8); } 50% { filter: drop-shadow(0 0 38px #ffd700) drop-shadow(0 0 18px #fff2a8); } }

    .titulo-carmesi {
        font-size: 2.2rem; font-weight: 900; letter-spacing: 2px;
        background: linear-gradient(90deg, #960018, #ff3355, #ffd6dd, #960018);
        background-size: 220% auto;
        background-clip: text; -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: brilloTexto 3.5s linear infinite;
        margin-bottom: 20px;
        filter: drop-shadow(0 0 14px rgba(255, 51, 85, .45));
    }

    
    .admin-container { max-width: 1100px; margin: 40px auto; padding: 20px; background: rgba(10, 0, 20, 0.85); border: 2px solid #ff0055; box-shadow: 0 0 30px rgba(255, 0, 85, 0.3); border-radius: 20px; }
    .admin-table { width: 100%; border-collapse: collapse; margin-top: 20px; color: #fff; text-align: left; }
    .admin-table th { background: #ff0055; color: white; padding: 12px; font-size: 13px; text-transform: uppercase; border: 1px solid #330011; }
    .admin-table td { padding: 12px; border: 1px solid #330022; background: rgba(20, 0, 40, 0.6); }
    .admin-input-table { width: 80px; padding: 6px; margin: 0; background: rgba(0,0,0,0.5); border: 1px solid #ff0055; border-radius: 6px; color: #fff; text-align: center; }
    .btn-admin-save { background: linear-gradient(90deg, #00ffcc, #00aaff); color: black; font-size: 12px; padding: 6px 12px; border-radius: 8px; }
    .btn-admin-edit { background: linear-gradient(90deg, #d400ff, #6a00ff); color: white; font-size: 12px; padding: 6px 12px; border-radius: 8px; }
    .btn-admin-del { background: linear-gradient(90deg, #ff4444, #990000); color: white; font-size: 12px; padding: 6px 12px; border-radius: 8px; }

.admin-title {
    background: linear-gradient(90deg, #ff0055, #ffcc00) !important;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    color: transparent;
}
</style>
</head>
<body>

<div id="boostersGlobal" class="hidden"></div>


<div id="loginScreen" class="card center">
    <h1>RAZONIA</h1>
    <input id="user" placeholder="Usuario">
    <input id="pass" type="password" placeholder="Contraseña">
    <button onclick="login()">Ingresar</button>
    <button class="outline-btn" onclick="mostrarRegistro()">Registrarse</button>
    <p id="loginMsg" style="margin-top: 15px; font-size: 14px;"></p>
</div>


<div id="registerScreen" class="card center hidden">
    <h1>Crear Cuenta</h1>
    <p style="font-size: 12px; color: #9a9a9a; margin: 0 0 14px;">
        El carné y el correo no se guardan, solo se utilizan para verificar que seas estudiante de la UMES.
    </p>
    <input id="regCarne" placeholder="Carné" type="text">
    <input id="regEmail" placeholder="Correo Institucional" type="email">
    <input id="regNombre" placeholder="Nombre Completo" type="text">
    <input id="regUser" placeholder="Usuario" type="text">
    <input id="regPass" placeholder="Contraseña" type="password">
    <input id="regPassConfirm" placeholder="Confirmar Contraseña" type="password">
    <button onclick="completarRegistro()" style="background: linear-gradient(90deg, #00ff88, #00ccff);">Registrarse</button>
    <button onclick="volverLogin()" style="background: linear-gradient(90deg, #ff6666, #cc3333);">Cancelar</button>
    <p id="regMsg" style="margin-top: 15px; font-size: 14px;"></p>
</div>

<div id="dashboard" class="hidden">
    <div class="topbar">
        <div style="display: flex; align-items: center; gap: 18px;">
            <img src="images/Logoumes.avif" alt="Logo Universidad" style="width: 80px; height: 80px; border-radius: 16px; object-fit: contain;">
            <span id="welcome"></span>
        </div>
        <span id="rankLabel" style="background:#d400ff; padding:4px 10px; border-radius:15px; font-size:12px;">Estudiante</span>
        <span>XP: <span id="points">0</span></span>
        <span id="vidasDisp">❤️ x3</span>
        <button onclick="abrirPremios()">Tienda</button>
        <button onclick="logout()">Salir</button>
    </div>
    <div class="card center">
        <h2 id="dashTitle">Niveles</h2>
        <div id="insigniaRazonia" class="hidden" style="border:1px solid #ffd700; background:rgba(255,215,0,.1); color:#ffd700; padding:10px 14px; margin:12px auto 0; max-width:360px; font-size:14px; font-weight:800;">
            🏆 Razonia Completado
        </div>
        <div id="insigniaHacker" class="hidden" style="border:1px solid #960018; background:rgba(150,0,24,.15); color:#ff3355; padding:10px 14px; margin:10px auto 0; max-width:390px; font-size:14px; font-weight:800;">
            🎖️ Hacker del Pensamiento Lógico
        </div>
        <div id="levelsGrid" style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 10px; margin-top: 20px;"></div>
    </div>
</div>
<div id="gameScreen" class="hidden">
    <div class="card center">
        <div id="vidasJuego" style="font-size: 1.2rem; margin-bottom: 15px; font-weight: bold;"></div>
        <h2 id="levelTitle"></h2>
        <p id="question" style="font-size: 1.2rem; margin: 25px 0; min-height: 50px;"></p>
        <input id="answer" placeholder="Respuesta...">
        <br>
        <button onclick="checkAnswer()">Responder</button>
        <button onclick="back()">Volver</button>
        <div id="feedback" style="margin-top: 15px; min-height: 20px; font-weight: bold;"></div>
    </div>
</div>
<div id="adminDashboard" class="hidden">
    <div class="topbar" style="border-bottom: 1px solid #ff0055;">
        <div style="display: flex; align-items: center; gap: 15px;">
            <img src="images/Logoumes.avif" alt="Logo Universidad" style="width: 60px; height: 60px; object-fit: contain;">
            <h2 style="margin:0; font-size: 1.5rem; color: #ff0055;">PANEL DE ADMINISTRADOR - RAZONIA</h2>
        </div>
        <button onclick="logout()" style="background: linear-gradient(90deg, #ff4444, #990000);">Cerrar</button>
    </div>
    <div class="admin-container">
        <div style="background:rgba(255,0,85,0.1); padding:20px; margin:20px 0; border-radius:15px; border:1px solid rgba(255,0,85,0.3);">
            <h3 style="color:#ff0055; margin-bottom:15px;">⚙️ Cambiar Credenciales del Admin</h3>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px;">
                <input type="text" id="adminNewUser" placeholder="Nuevo Usuario" style="width:100%;">
                <input type="password" id="adminNewPass" placeholder="Nueva Contraseña" style="width:100%;">
                <button onclick="guardarCredencialesAdmin()" style="grid-column:span 2; background:linear-gradient(90deg, #ff0055, #cc0044);">Actualizar Credenciales</button>
                <p id="adminMsg" style="grid-column:span 2; font-size:12px; margin-top:10px;"></p>
            </div>
        </div>

        <h3 class="cyber-title admin-title">Panel de Control General de Usuarios</h3>
        <p style="font-size: 13px; color: #bbb;">Modifica las métricas directamente en las celdas y presiona "Guardar" para impactar la Base de Datos MySQL.</p>
        
        <div style="overflow-x: auto;">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Usuario</th>
                        <th>XP</th>
                        <th>Nivel Máx</th>
                        <th>Pistas</th>
                        <th>Resoluciones</th>
                        <th>Vidas</th>
                        <th>Vidas +1</th>
                        <th>Doble XP</th>
                        <th>Saltar Nivel</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="tablaUsuariosAdmin">
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="editUserModal" class="hidden">
    <div class="modalContent" style="
        max-width:500px;
        width:90%;
        border:1px solid #ff0055;
        box-shadow:0 0 25px rgba(255,0,85,.5);
    ">
        <span class="closeBtn" onclick="cerrarEditUser()">✕</span>

        <h2 style="color:#ff0055; margin-bottom:20px;">
            ACTUALIZAR DATOS
        </h2>

        <input type="hidden" id="editUserId">

        <input type="text"
               id="editUserUsername"
               placeholder="Usuario">

        <input type="password"
               id="editUserPassword"
               placeholder="Nueva Contraseña">

        <button
            onclick="guardarCredencialesUsuario()"
            style="
                width:100%;
                background:linear-gradient(90deg,#ff0055,#cc0044);
                margin-top:15px;
            ">
            Guardar Cambios
        </button>

        <p id="editUserMsg"
           style="font-size:12px;margin-top:10px;text-align:center;">
        </p>
    </div>
</div>

<!-- MODALS DE CONTROL DE FLUJO -->
<div id="correctModal" class="hidden">
    <div class="modalContent">
        <h2 style="color:#44ff57;">✔ ¡Correcto!</h2>
        <p id="explicacion" style="margin:20px 0;"></p>
        <button onclick="cerrarModal()">Menú</button>
        <button onclick="siguienteNivel()">Siguiente</button>
    </div>
</div>

<div id="loseModal" class="hidden">
    <div class="modalContent">
        <h2 style="color:#ff4444;">❌ Sin Vidas</h2>
        <p>Has retrocedido 3 niveles en tu árbol lógico.</p>
        <button onclick="cerrarLoseModal()">Entendido</button>
    </div>
</div>

<div id="premiosScreen" class="hidden">
    <div class="card center">
        <h2>Tienda de Boosters</h2>
        <div id="xpTienda"

             style="font-size:20px;margin:15px;color:#ffd700;">

        </div>
        <div id="boostersTienda" style="display:flex; flex-wrap:wrap; justify-content:center; gap:10px; margin:20px 0;"></div>
        <button onclick="volverMenu()">Cerrar</button>
    </div>
</div>

<div id="welcomeOverlay" class="hidden">
    <div class="modalContent">
        <span class="closeBtn" onclick="cerrarBienvenida()">×</span>
        <h1>BIENVENIDO A RAZONIA</h1>
        <p style="margin-bottom: 15px;">Plataforma interactiva diseñada para potenciar el desarrollo del pensamiento lógico a través de ejercicios dinámicos y progresivos.<br>Los usuarios pueden resolver retos, poner a prueba sus habilidades y mejorar su razonamiento.</p>
        <p style="font-size: 14px; color: #bbb;">Desarrollado por:<br><strong>Percy Santizo, Sara Zapet, Natanael Sazo y Amilcar Morales.</strong></p>
        <p style="margin-top: 20px; font-size: 12px; color: #0a7611;">Universidad Mesoamericana</p>
    </div>
</div>

<div id="victoryOverlay" class="hidden">
    <div class="modalContent" style="max-width: 600px; border-color: #ffd700; box-shadow: 0 0 50px rgba(255, 215, 0, 0.4);">
        <h1 class="titulo-legendario">¡RAZONIA COMPLETADO!</h1>
        <div class="insignia-final">🏆</div>
        <p style="font-size: 1.3rem; font-weight: bold; margin-bottom: 15px; color: #fff;">¡Felicidades, completaste los 90 niveles principales!</p>
        <p style="color: #ccc; line-height: 1.6; margin-bottom: 25px; font-size: 0.95rem;">Has desbloqueado la Zona Extrema y recibiste la insignia Razonia Completado. Ahora puedes avanzar por los niveles extra.</p>
        <div id="recompensaFinal" style="border:1px solid #ffd700; background:rgba(255,215,0,.08); padding:14px; margin:0 0 22px; font-size:.9rem; color:#ffe58a;"></div>
        <p style="font-size: 0.85rem; color: #ffd700; letter-spacing: 1px; margin-bottom: 20px;">UNIVERSIDAD MESOAMERICANA Y EQUIPO DE DESAROLLO   2026</p>
        <button onclick="resetearDesdeVictoria()" style="background: linear-gradient(90deg, #ffd700, #daa520); color: black; font-weight: 800; padding: 15px 30px; border-radius: 50px;">VOLVER AL MENÚ PRINCIPAL</button>
    </div>
</div>

<div id="hackerOverlay" class="hidden">
    <div class="modalContent" style="max-width: 600px; border-color: #960018; box-shadow: 0 0 50px rgba(150, 0, 24, 0.55); background:rgba(24,0,8,0.96);">
        <h1 class="titulo-carmesi">¡ZONA EXTREMA COMPLETADA!</h1>
        <div style="font-size:64px; margin:12px 0; color:#ff3355;">🎖️ </div>
        <p style="font-size: 1.3rem; font-weight: bold; margin-bottom: 15px; color: #ffccd3;">Hacker del Pensamiento Lógico</p>
        <p style="color: #f0b3bd; line-height: 1.6; margin-bottom: 25px; font-size: 0.95rem;">Superaste los niveles extra y dominaste los temas mas extremos de Razonia. Tu nueva insignia queda marcada en el menú de niveles.</p>
        <div style="border:1px solid #960018; background:rgba(150,0,24,.16); padding:14px; margin:0 0 22px; font-size:.9rem; color:#ffb3c1;">
            <strong>Insignia desbloqueada:</strong><br>Hacker del Pensamiento Lógico
        </div>
        <button onclick="resetearDesdeHacker()" style="background: linear-gradient(90deg, #960018, #ff3355); color: white; font-weight: 800; padding: 15px 30px; border-radius: 50px;">VOLVER AL MENÚ PRINCIPAL</button>
    </div>
</div>

<script>
let currentUser = null;
let puntos = 0;
let nivelMaximo = 1; 
let nivelEnJuego = 1;
let vidas = 3;
let ejercicioActual = null;
let dobleXPActivo = false;
let modoExtremo = false;
let boostersComprados = { pista:0, resolver:0, vida:0, doblexp:0, saltar:0 };

let preguntasMostradasPorNivel = {};

const tiendaData = [
    {id:"pista", nombre:"Pista", costo:20, color:"#00ffcc", icono:"💡"},
    {id:"resolver", nombre:"Resolver", costo:100, color:"#ff4444", icono:"⚡"},
    {id:"vida", nombre:"Vida +1", costo:35, color:"#44ff57", icono:"❤️"},
    {id:"doblexp", nombre:"Doble XP", costo:50, color:"#ffd700", icono:"🔥"},
    {id:"saltar", nombre:"Saltar", costo:60, color:"#00aaff", icono:"⏭"}
];
async function login() {
    const userVal = document.getElementById("user").value.trim();
    const passVal = document.getElementById("pass").value.trim();
    const msg = document.getElementById("loginMsg");
    
    if(!userVal || !passVal) { alert("Completa usuario y contraseña"); return; }

    try {
        // PRIMERO INTENTA VALIDAR COMO ADMIN
        const resAdmin = await fetch("api/auth/admin_credenciales.php", {
            method: "POST",
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ accion: "login", user: userVal, pass: passVal })
        });
        const dataAdmin = await resAdmin.json();
        if (dataAdmin.ok) {
            currentUser = "Admin_Umes";
            document.getElementById("loginScreen").classList.add("hidden");
            document.getElementById("adminDashboard").classList.remove("hidden");
            cargarUsuariosPanelAdmin();
            return;
        }

        // SI NO ES ADMIN, VALIDA COMO ESTUDIANTE
        const res = await fetch("api/auth/login.php", {
            method: "POST",
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ user: userVal, pass: passVal })
        });
        const data = await res.json();
        if (data.ok) {
            currentUser = userVal;
            puntos = parseInt(data.xp) || 0;
            nivelMaximo = parseInt(data.nivel) || 1;
            const vidasGuardadas = parseInt(data.vidas);
            vidas = Number.isNaN(vidasGuardadas) ? 3 : vidasGuardadas;
            boostersComprados = data.boosters || { pista:0, resolver:0, vida:0, doblexp:0, saltar:0 };
            
            document.getElementById("loginScreen").classList.add("hidden");
            document.getElementById("dashboard").classList.remove("hidden");
            document.getElementById("welcome").innerText = currentUser;
            updateDashboard();
        } else { msg.style.color = "#ff4444"; msg.innerText = data.msg || "Credenciales incorrectas."; }
    } catch (e) { alert("Error crítico de comunicación con el API PHP"); }
}

function mostrarRegistro() {
    document.getElementById("loginScreen").classList.add("hidden");
    document.getElementById("registerScreen").classList.remove("hidden");
    document.getElementById("regMsg").innerText = "";
}

function volverLogin() {
    document.getElementById("registerScreen").classList.add("hidden");
    document.getElementById("loginScreen").classList.remove("hidden");
    document.getElementById("loginMsg").innerText = "";
    // Limpiar campos
    document.getElementById("regCarne").value = "";
    document.getElementById("regEmail").value = "";
    document.getElementById("regNombre").value = "";
    document.getElementById("regUser").value = "";
    document.getElementById("regPass").value = "";
    document.getElementById("regPassConfirm").value = "";
}

async function completarRegistro() {
    const carnee = document.getElementById("regCarne").value.trim();
    const email = document.getElementById("regEmail").value.trim();
    const nombre = document.getElementById("regNombre").value.trim();
    const user = document.getElementById("regUser").value.trim();
    const pass = document.getElementById("regPass").value.trim();
    const passConfirm = document.getElementById("regPassConfirm").value.trim();
    const msg = document.getElementById("regMsg");

    if (!carnee || !email || !nombre || !user || !pass || !passConfirm) {
        msg.style.color = "#ff4444";
        msg.innerText = "❌ Completa todos los campos";
        return;
    }

    if (!email.toLowerCase().endsWith("@umes.edu.gt")) {
        msg.style.color = "#ff4444";
        msg.innerText = "❌ Debe usar un correo institucional";
        return;
    }

    if (pass !== passConfirm) {
        msg.style.color = "#ff4444";
        msg.innerText = "❌ Las contraseñas no coinciden";
        return;
    }

    if (pass.length < 5) {
        msg.style.color = "#ff4444";
        msg.innerText = "❌ La contraseña debe tener mínimo 5 caracteres";
        return;
    }

    try {
        const res = await fetch("api/auth/register.php", {
            method: "POST",
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ carnee, email, nombre, user, pass })
        });
        const data = await res.json();
        if (data.ok) {
            msg.style.color = "#44ff57";
            msg.innerText = "✅ ¡Registro exitoso! Redirigiendo al login...";
            setTimeout(() => volverLogin(), 2000);
        } else {
            msg.style.color = "#ff4444";
            msg.innerText = "❌ " + (data.msg || "Error de registro");
        }
    } catch (e) {
        msg.style.color = "#ff4444";
        msg.innerText = "❌ Error en la comunicación con el servidor";
    }
}

async function saveUser() {
    if(!currentUser || currentUser === "Admin_Umes") return;
    fetch("api/users/save.php", {
        method: "POST",
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ user: currentUser, xp: puntos, nivel: nivelMaximo, vidas: vidas, boosters: boostersComprados })
    });
}

function updateDashboard() {
    modoExtremo = false;
    document.getElementById("dashTitle").innerText = "Niveles";
    document.getElementById("dashTitle").style.color = "white";
    document.getElementById("points").innerText = puntos;
    document.getElementById("vidasDisp").innerText = "❤️ x" + vidas;
    actualizarInsignias();
    const grid = document.getElementById("levelsGrid");
    grid.innerHTML = "";

    for (let i = 1; i <= 90; i++) {
        let btn = document.createElement("button");
        btn.innerText = i;
        if (i > nivelMaximo) btn.classList.add("locked");
        else if (i >= 61) btn.classList.add("gold");
        else if (i >= 31) btn.classList.add("silver");
        btn.onclick = () => startLevel(i);
        grid.appendChild(btn);
    }

    let btnEx = document.createElement("button");
    btnEx.innerText = "ZONA EXTREMA";
    btnEx.style.marginTop = "15px"; btnEx.style.gridColumn = "span 5";

    if (nivelMaximo > 90) {
        btnEx.style.background = "linear-gradient(90deg, #960018 , #4a000c)";
        btnEx.onclick = verNivelesBonus;
    } else {
        btnEx.style.background = "#222"; btnEx.classList.add("locked");
    }
    grid.appendChild(btnEx);
    actualizarBoostersVisibles();
}

function verNivelesBonus() {
    modoExtremo = true;
    document.getElementById("dashTitle").innerText = "ZONA EXTREMA";
    document.getElementById("dashTitle").style.color = "#960018"; 
    const grid = document.getElementById("levelsGrid");
    grid.style.gridTemplateColumns = "repeat(4, 1fr)"; grid.innerHTML = "";

    for (let i = 91; i <= 120; i++) {
        let btn = document.createElement("button");
        btn.innerText = "Extremo " + (i - 90);
        btn.style.fontSize = "10px"; btn.style.background = "linear-gradient(90deg, #960018, #4a000c)";
        if (i > nivelMaximo) btn.classList.add("locked");
        btn.onclick = () => startLevel(i);
        grid.appendChild(btn);
    }

    let btnVolver = document.createElement("button");
    btnVolver.innerText = "VOLVER"; btnVolver.style.background = "#444";
    btnVolver.style.gridColumn = "span 4"; btnVolver.onclick = () => { grid.style.gridTemplateColumns = "repeat(5, 1fr)"; updateDashboard(); };
    grid.appendChild(btnVolver);
}

async function startLevel(n) {
    nivelEnJuego = n;
    
    try {
        // Cargar pregunta desde el API
        const res = await fetch(`api/game/cargar_pregunta.php?nivel=${n}`);
        const data = await res.json();
        
        if (!data.ok) {
            alert("Error cargando nivel: " + data.error);
            return;
        }
        
        ejercicioActual = { r: data.respuesta, exp: data.explicacion, pista: data.pista };
        
        document.getElementById("feedback").innerHTML = "";
        document.getElementById("dashboard").classList.add("hidden");
        document.getElementById("gameScreen").classList.remove("hidden");
        document.getElementById("vidasJuego").innerText = "❤️ x" + vidas;
        document.getElementById("levelTitle").innerText = n > 90 ? "Extremo " + (n-90) : "Nivel " + n;
        document.getElementById("question").innerText = data.pregunta;
        document.getElementById("answer").value = "";
        actualizarBoostersVisibles();
    } catch (e) {
        console.error("Error al cargar pregunta:", e);
        alert("Error cargando el nivel");
    }
}

function checkAnswer() {
    const val = document.getElementById("answer").value.trim().toLowerCase();
    if (val === ejercicioActual.r.toLowerCase()) {
        puntos += dobleXPActivo ? 20 : 10;
        dobleXPActivo = false;
        if (nivelEnJuego === nivelMaximo && nivelMaximo < 120) nivelMaximo++;
        document.getElementById("explicacion").innerText = ejercicioActual.exp;
        document.getElementById("correctModal").classList.remove("hidden");
        preguntasMostradasPorNivel[nivelEnJuego] = [];
        saveUser();
    } else {
        vidas--;
        document.getElementById("vidasJuego").innerText = "❤️ x" + vidas;
        if (vidas <= 0) {
            nivelMaximo = Math.max(1, nivelMaximo - 3);
            vidas = 3;
            document.getElementById("loseModal").classList.remove("hidden");
            saveUser();
        } else { 
            document.getElementById("feedback").innerHTML = `<span style="color:#ff4444;">Incorrecto ❌</span>`;
            saveUser();
        }
    }
}

function back() { document.getElementById("gameScreen").classList.add("hidden"); document.getElementById("dashboard").classList.remove("hidden"); if(modoExtremo) verNivelesBonus(); else updateDashboard(); }
function tieneInsigniaRazonia() {
    if (!currentUser) return false;
    return nivelMaximo > 90 || localStorage.getItem(`razonia_recompensa_final_${currentUser}`) === "true";
}

function tieneInsigniaHacker() {
    if (!currentUser) return false;
    return localStorage.getItem(`razonia_hacker_final_${currentUser}`) === "true";
}

function actualizarInsignias() {
    const insigniaRazonia = document.getElementById("insigniaRazonia");
    const insigniaHacker = document.getElementById("insigniaHacker");

    if (insigniaRazonia && tieneInsigniaRazonia()) {
        insigniaRazonia.classList.remove("hidden");
    } else if (insigniaRazonia) {
        insigniaRazonia.classList.add("hidden");
    }

    if (insigniaHacker && tieneInsigniaHacker()) {
        insigniaHacker.classList.remove("hidden");
    } else if (insigniaHacker) {
        insigniaHacker.classList.add("hidden");
    }
}

function aplicarInsigniaHacker() {
    const hackerKey = `razonia_hacker_final_${currentUser}`;

    if (localStorage.getItem(hackerKey) !== "true") {
        localStorage.setItem(hackerKey, "true");
    }

    actualizarInsignias();
}

function aplicarRecompensaRazonia() {
    const recompensaKey = `razonia_recompensa_final_${currentUser}`;
    const recompensa = document.getElementById("recompensaFinal");

    if (localStorage.getItem(recompensaKey) === "true") {
        recompensa.innerHTML = "<strong>Recompensa ya reclamada:</strong><br>Tu insignia Razonia Completado sigue activa en esta cuenta.";
        actualizarInsignias();
        return;
    }

    puntos += 500;
    boostersComprados.pista = (boostersComprados.pista || 0) + 3;
    boostersComprados.resolver = (boostersComprados.resolver || 0) + 1;
    boostersComprados.vida = (boostersComprados.vida || 0) + 3;
    boostersComprados.doblexp = (boostersComprados.doblexp || 0) + 2;
    boostersComprados.saltar = (boostersComprados.saltar || 0) + 1;

    localStorage.setItem(recompensaKey, "true");
    recompensa.innerHTML = "<strong>Recompensa desbloqueada:</strong><br>+500 XP, +3 pistas, +1 resolver, +3 vidas +1, +2 doble XP y +1 saltar nivel.";
    actualizarInsignias();
    saveUser();
}
function siguienteNivel() {
    document.getElementById("correctModal").classList.add("hidden");

    if(nivelEnJuego === 90) {
        aplicarRecompensaRazonia();
        document.getElementById("gameScreen").classList.add("hidden");
        document.getElementById("victoryOverlay").classList.remove("hidden");
    } else if(nivelEnJuego >= 120) {
        aplicarInsigniaHacker();
        document.getElementById("gameScreen").classList.add("hidden");
        document.getElementById("hackerOverlay").classList.remove("hidden");
    } else {
        startLevel(nivelEnJuego + 1);
    }
}
function resetearDesdeVictoria() { document.getElementById("victoryOverlay").classList.add("hidden"); document.getElementById("dashboard").classList.remove("hidden"); updateDashboard(); }
function resetearDesdeHacker() { document.getElementById("hackerOverlay").classList.add("hidden"); document.getElementById("dashboard").classList.remove("hidden"); updateDashboard(); }

function actualizarBoostersVisibles() {
    const cont = document.getElementById("boostersGlobal"); cont.innerHTML = "";
    if(!currentUser || currentUser === "Admin_Umes") return;
    tiendaData.forEach(info => {
        const cantidad = boostersComprados[info.id] || 0;
        let btn = document.createElement("div"); btn.className = "boosterBtn";
        if (cantidad > 0) {
            btn.style.backgroundColor = info.color; btn.innerHTML = `${info.icono} <span>x${cantidad}</span>`;
            btn.onclick = () => usarBooster(info.id);
        } else { btn.classList.add("empty"); btn.innerHTML = `${info.icono} <span>0</span>`; }
        cont.appendChild(btn);
    });
    cont.classList.remove("hidden");
}

function usarBooster(tipo) {
    const enJuego = !document.getElementById("gameScreen").classList.contains("hidden");
    if (boostersComprados[tipo] <= 0) return;
    if (tipo === "pista" && enJuego) document.getElementById("feedback").innerHTML = `💡 ${ejercicioActual.pista}`;
    else if (tipo === "resolver" && enJuego) { document.getElementById("answer").value = ejercicioActual.r; checkAnswer(); }
    else if (tipo === "vida") { vidas++; document.getElementById("vidasJuego").innerText = "❤️ x" + vidas; updateDashboard(); }
    else if (tipo === "doblexp" && enJuego) { dobleXPActivo = true; alert("Multiplicador Fénix activado: Doble XP en este nodo"); }
    else if (tipo === "saltar" && enJuego) siguienteNivel();
    else { alert("Acción permitida solo dentro de una simulación de nivel activa."); return; }
    boostersComprados[tipo]--; saveUser(); actualizarBoostersVisibles();
}

function abrirPremios() {
    document.getElementById("xpTienda").innerText =
    `XP Disponible: ${puntos}`;
    document.getElementById("dashboard").classList.add("hidden"); document.getElementById("premiosScreen").classList.remove("hidden");
    document.getElementById("premiosScreen").querySelector("h2").innerText =
    `Tienda de Boosters`;
    const cont = document.getElementById("boostersTienda"); cont.innerHTML = "";
    tiendaData.forEach(b => {
        let btn = document.createElement("button"); btn.innerHTML = `${b.icono} ${b.nombre}<br>${b.costo} XP`;
        btn.style.background = b.color; btn.style.color = "#000";
        btn.onclick = () => {

    if (puntos < b.costo){
        alert("Energía XP insuficiente.");
        return;
    }

    puntos -= b.costo;

    boostersComprados[b.id] =
        (boostersComprados[b.id] || 0) + 1;

    saveUser();

    
    document.getElementById("xpTienda").innerText =
        `XP Disponible: ${puntos}`;

    
    actualizarBoostersVisibles();

    
    abrirPremios();
};
        cont.appendChild(btn);
    });
}

function volverMenu() { document.getElementById("premiosScreen").classList.add("hidden"); document.getElementById("dashboard").classList.remove("hidden"); actualizarBoostersVisibles(); }
function cerrarModal() { document.getElementById("correctModal").classList.add("hidden"); back(); }
function cerrarLoseModal() { document.getElementById("loseModal").classList.add("hidden"); back(); }
function cerrarBienvenida() { 
    const overlay = document.getElementById("welcomeOverlay");
    sessionStorage.setItem("bienvenidaCerrada", "true");
    overlay.classList.remove("show-welcome");
    overlay.classList.add("hidden");
}
function logout() { location.reload(); }

async function cargarUsuariosPanelAdmin() {
    const tbody = document.getElementById("tablaUsuariosAdmin");
    tbody.innerHTML = "<tr><td colspan='10' style='text-align:center; padding:20px;'>Estableciendo conexión con MySQL...</td></tr>";
    
    try {
        const res = await fetch("./api/admin/list.php")
        const data = await res.json();
        
        if(data.ok) {
            tbody.innerHTML = "";
            if(data.usuarios.length === 0) {
                tbody.innerHTML = "<tr><td colspan='10' style='text-align:center;'>Ningún estudiante registrado en la base de datos.</td></tr>";
                return;
            }
            console.log(data.usuarios);
            
            data.usuarios.forEach(u => {
                let tr = document.createElement("tr");
                tr.innerHTML = `
                    <td><strong>${u.user}</strong></td>
                    <td><input type="number" class="admin-input-table" id="adm-xp-${u.user}" value="${u.xp}"></td>
                    <td><input type="number" class="admin-input-table" id="adm-lvl-${u.user}" value="${u.nivel}"></td>
                    <td><input type="number" class="admin-input-table" id="adm-bst-pista-${u.user}" value="${u.pista}"></td>
                    <td><input type="number" class="admin-input-table" id="adm-bst-res-${u.user}" value="${u.resolver}"></td>
                    <td><input type="number" class="admin-input-table" id="adm-vidas-${u.user}" value="${u.vidas}"></td>
                    <td><input type="number" class="admin-input-table" id="adm-bst-vida-${u.user}" value="${u.vida}"></td>
                    <td><input type="number" class="admin-input-table" id="adm-bst-dxp-${u.user}" value="${u.doblexp}"></td>
                    <td><input type="number" class="admin-input-table" id="adm-bst-slt-${u.user}" value="${u.saltar}"></td>

                    <td style="text-align:center;">
                    <button class="btn-admin-save"
                     onclick="guardarCambiosAdmin('${u.user}')">
                     Guardar
                     </button>
                     
                      <button
                      class="btn-admin-edit"
                      data-id="${u.id}"
                      data-user="${u.user}"
                      onclick="abrirEditUser(
                      this.dataset.id,
                      this.dataset.user
                      )">
                      Editar
                      </button>
                      <button class="btn-admin-del"
                      onclick="eliminarUsuarioAdmin('${u.user}')">
                      Eliminar
                      </button>
                      </td> `;
                tbody.appendChild(tr);
            });
        } else { tbody.innerHTML = "<tr><td colspan='10' style='color:red;'>Error al procesar la lista.</td></tr>"; }
    } catch(e) { tbody.innerHTML = "<tr><td colspan='10' style='color:red;'>Error de conexión física con api/admin/list.php</td></tr>"; }
}

async function guardarCambiosAdmin(username) {
    const datos = {
        user: username,
        xp: document.getElementById(`adm-xp-${username}`).value,
        nivel: document.getElementById(`adm-lvl-${username}`).value,
        vidas: document.getElementById(`adm-vidas-${username}`).value,
        pista: document.getElementById(`adm-bst-pista-${username}`).value,
        resolver: document.getElementById(`adm-bst-res-${username}`).value,
        vida: document.getElementById(`adm-bst-vida-${username}`).value,
        doblexp: document.getElementById(`adm-bst-dxp-${username}`).value,
        saltar: document.getElementById(`adm-bst-slt-${username}`).value
    };

    try {
        const res = await fetch("api/admin/update.php", {
            method: "POST",
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(datos)
        });
        const result = await res.json();
        if(result.ok) { alert(`Métricas del estudiante ${username} actualizadas en MySQL.`); cargarUsuariosPanelAdmin(); } 
        else { alert("Error al actualizar: " + result.msg); }
    } catch(e) { alert("Error de enlace con el archivo update de administración."); }
}

async function eliminarUsuarioAdmin(username) {
    if(!confirm(`¿Deseas purgar por completo al usuario "${username}" del sistema MySQL? Esta acción no se puede revertir.`)) return;

    try {
        const res = await fetch("api/admin/delete.php", {
            method: "POST",
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ user: username })
        });
        const result = await res.json();
        if(result.ok) { alert("Usuario eliminado de la base de datos."); cargarUsuariosPanelAdmin(); } 
        else { alert("No se pudo eliminar."); }
    } catch(e) { alert("Error en el canal de eliminación."); }
}

async function guardarCredencialesAdmin() {

    const user = document.getElementById("adminNewUser").value.trim();
    const pass = document.getElementById("adminNewPass").value.trim();
    const msg = document.getElementById("adminMsg");

    if(!user || !pass){
        msg.style.color = "#ff4444";
        msg.innerText = "Completa todos los campos";
        return;
    }

    try{

        const res = await fetch("api/auth/update_admin.php",{
            method:"POST",
            headers:{
                "Content-Type":"application/json"
            },
            body:JSON.stringify({
                user:user,
                pass:pass
            })
        });

        const data = await res.json();

        if(data.ok){
            msg.style.color = "#44ff57";
            msg.innerText = "Credenciales actualizadas";
        }else{
            msg.style.color = "#ff4444";
            msg.innerText = data.msg;
        }

    }catch(e){
        msg.style.color = "#ff4444";
        msg.innerText = "Error de conexión";
    }
}

function abrirEditUser(id,user){

    console.log("ID:", id);
    console.log("USER:", user);

    document.getElementById("editUserId").value = id;
    document.getElementById("editUserUsername").value = user;
    document.getElementById("editUserPassword").value = "";

    document.getElementById("editUserMsg").innerText = "";

    document.getElementById("editUserModal").classList.remove("hidden");
}

function cerrarEditUser(){

    document.getElementById("editUserModal").classList.add("hidden");
}

async function guardarCredencialesUsuario(){

    const id = document.getElementById("editUserId").value;
    const user = document.getElementById("editUserUsername").value.trim();
    const pass = document.getElementById("editUserPassword").value.trim();

    const msg = document.getElementById("editUserMsg");

    if(!user){
        msg.style.color = "#ff4444";
        msg.innerText = "Completa los campos requeridos";
        return;
    }

    try{

        const res = await fetch("api/users/update.php",{
    method:"POST",
    headers:{
        "Content-Type":"application/json"
    },
    body:JSON.stringify({
        id:id,
        user:user,
        pass:pass
    })
});

        const data = await res.json();

        if(data.ok){

            msg.style.color = "#44ff57";
            msg.innerText = "Usuario actualizado";

            setTimeout(()=>{
                cerrarEditUser();
                cargarUsuariosPanelAdmin();
            },1000);

        }else{

            msg.style.color = "#ff4444";
            msg.innerText = data.msg;
        }

    }catch(e){

        msg.style.color = "#ff4444";
        msg.innerText = "Error de conexión";
    }
}

document.addEventListener("DOMContentLoaded", () => {
    const welcomeOverlay = document.getElementById("welcomeOverlay");
    if (sessionStorage.getItem("bienvenidaCerrada") !== "true") {
        welcomeOverlay.classList.remove("hidden");
        welcomeOverlay.classList.add("show-welcome");
    }

    const modal = document.getElementById("editUserModal");

    modal.addEventListener("click", function(e){

        if(e.target === modal){
            cerrarEditUser();
        }

    });

});

window.onload = () => {
};
</script>
</body>
</html>
