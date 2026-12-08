// MySQL/PHP authentication layer for NutriFit. Load this AFTER js/app.js.
(() => {
  const $ = id => document.getElementById(id);
  const api = endpoint => `api/${endpoint}.php`;
  async function request(endpoint, data) {
    const res = await fetch(api(endpoint), {method: data ? 'POST' : 'GET', headers: data ? {'Content-Type':'application/json'} : {}, credentials:'same-origin', body: data ? JSON.stringify(data) : undefined});
    const result = await res.json();
    if (!res.ok || !result.success) throw new Error(result.message || 'Request failed.');
    return result;
  }
  function toast(msg){ if(typeof window.showToast==='function') window.showToast(msg); else alert(msg); }
  const page = location.pathname.split('/').pop().toLowerCase();
  const publicPages = ['index.html','register.html','intro.html',''];

  const register = $('registerForm');
  if(register){
    register.addEventListener('submit', async e => {
      e.preventDefault();
      const name=$('regName').value.trim(), email=$('regEmail').value.trim(), password=$('regPassword').value, confirm=$('confirmPassword').value;
      if(password.length<8) return toast('Use a password with at least 8 characters.');
      if(password!==confirm) return toast('Passwords do not match.');
      try { const r=await request('register',{name,email,password}); toast(r.message); setTimeout(()=>location.href='index.html',900); }
      catch(err){toast(err.message);}
    });
  }
  const login = $('loginForm');
  if(login){
    login.addEventListener('submit', async e => {
      e.preventDefault();
      try { const r=await request('login',{email:$('loginEmail').value.trim(),password:$('loginPassword').value});
        if(typeof window.showWelcome==='function') window.showWelcome(r.user.name);
        setTimeout(()=>location.href='home.html',1100);
      } catch(err){toast(err.message);}
    });
  }
  async function loadSession(){
    try {
      const r=await request('me'); const u=r.user;
      localStorage.setItem('nutrifitCurrentUser',u.email);
      localStorage.setItem('nutrifitLoggedIn','true');
      localStorage.setItem('nutrifitProfile',JSON.stringify({name:u.name,email:u.email,age:u.age,height:u.height,weight:u.weight,diet:u.diet,goal:u.goal,activity:String(u.activity)}));
      if(page==='profile.html'){
        const map={profileName:u.name,profileEmail:u.email,profileAge:u.age,profileHeight:u.height,profileWeight:u.weight,dietPreference:u.diet,fitnessGoal:u.goal,profileActivity:String(u.activity)};
        Object.entries(map).forEach(([id,v])=>{if($(id))$(id).value=v;});
        if($('profileDisplayName'))$('profileDisplayName').textContent=u.name;
        if($('profileDisplayEmail'))$('profileDisplayEmail').textContent=u.email;
        if($('profileAvatar'))$('profileAvatar').textContent=u.name.charAt(0).toUpperCase();
      }
      if(page==='dashboard.html'){
        if($('dashWeight'))$('dashWeight').textContent=u.weight+' kg';
        if($('bmiHeight'))$('bmiHeight').value=u.height;
        if($('bmiWeight'))$('bmiWeight').value=u.weight;
      }
      return true;
    } catch(err){
      localStorage.removeItem('nutrifitLoggedIn');
      if(!publicPages.includes(page)) location.replace('index.html');
      return false;
    }
  }
  if(!publicPages.includes(page)) loadSession();
  const profileForm=$('profileForm');
  if(profileForm){
    profileForm.addEventListener('submit', async e=>{
      e.preventDefault();
      const data={name:$('profileName').value.trim(),email:$('profileEmail').value.trim(),age:Number($('profileAge').value),height:Number($('profileHeight').value),weight:Number($('profileWeight').value),diet:$('dietPreference').value,goal:$('fitnessGoal').value,activity:Number($('profileActivity').value)};
      try{const r=await request('save_profile',data);toast(r.message);await loadSession();}
      catch(err){toast(err.message);}
    });
  }
  window.logout=async function(){try{await request('logout',{});}catch(e){}localStorage.removeItem('nutrifitLoggedIn');localStorage.removeItem('nutrifitCurrentUser');localStorage.removeItem('nutrifitProfile');location.href='index.html';};
  // Optional global helper for saving water/activity events to MySQL.
  window.saveNutriFitWaterLog=amount=>request('log_water',{amount_ml:Number(amount)});
  window.saveNutriFitActivityLog=(name,minutes,kcal)=>request('log_activity',{activity_name:name,duration_minutes:Number(minutes),estimated_calories:Number(kcal)});
})();
