<?php
$path = $root . '/admin/compose-notification.html';
$script = <<<'JS'
(async()=>{
  if(!(await Auth.requireAdmin('send-notification'))) return;
  try {
    const [dR,sR]=await Promise.all([API.departments(),API.students.list('perPage=200&page=1')]);
    const deptSel=document.getElementById('notif-dept-sel');
    if(deptSel) (dR.data||[]).forEach(d=>deptSel.add(new Option(d.code+' – '+d.name.split(' ').slice(0,3).join(' '),d.id)));
    const stuSel=document.getElementById('notif-student-sel');
    if(stuSel) (sR.data||[]).forEach(s=>stuSel.add(new Option(s.fullName+' ('+s.regNo+')',s.id)));
  } catch(e){Toast.error('Could not load data',e.message);}
  renderPreview();
  ['notif-title','notif-message','notif-category'].forEach(id=>document.getElementById(id)?.addEventListener('input',renderPreview));
})();

function updateTargetInput(){
  const type=document.getElementById('notif-target-type').value;
  document.getElementById('notif-target-dept').style.display=type==='dept'?'':'none';
  document.getElementById('notif-target-student').style.display=type==='student'?'':'none';
}

const CAT_META={
  'card-ready':{icon:'bi-credit-card-fill',bg:'#E3F2FD',col:'#1565C0'},
  'request-update':{icon:'bi-arrow-repeat',bg:'#E0F2F1',col:'#00897B'},
  'registration':{icon:'bi-person-check-fill',bg:'#FFF8E1',col:'#F9A825'},
  'announcement':{icon:'bi-megaphone-fill',bg:'#F3E5F5',col:'#7B1FA2'},
};

function renderPreview(){
  const title=document.getElementById('notif-title').value||'Notification title';
  const msg=document.getElementById('notif-message').value||'Your message will appear here…';
  const cat=CAT_META[document.getElementById('notif-category').value]||CAT_META['announcement'];
  const type=document.getElementById('notif-target-type').value;
  const target=type==='dept'?document.getElementById('notif-dept-sel'):type==='student'?document.getElementById('notif-student-sel'):null;
  const targetName=target?(target.selectedOptions[0]?.textContent||'Not selected'):'All Users';
  document.getElementById('notif-preview').innerHTML=`<div class="notif-item"><div class="notif-icon" style="background:${cat.bg};color:${cat.col}"><i class="bi ${cat.icon}"></i></div><div class="notif-text"><div class="notif-title">${escHtml(title)}</div><div class="notif-desc">${escHtml(msg)}</div><div class="notif-time">To: ${escHtml(targetName)} · now</div></div></div>`;
}

async function sendNotification(){
  const title=document.getElementById('notif-title').value.trim();
  const message=document.getElementById('notif-message').value.trim();
  if(!title||!message){Toast.warning('Title and message required.');return;}
  const targetType=document.getElementById('notif-target-type').value;
  let targetId=null;
  if(targetType==='dept'){targetId=parseInt(document.getElementById('notif-dept-sel').value)||null; if(!targetId){Toast.warning('Select a department.');return;}}
  if(targetType==='student'){targetId=parseInt(document.getElementById('notif-student-sel').value)||null; if(!targetId){Toast.warning('Select a student.');return;}}
  try {
    await API.notifications.send({title,message,category:document.getElementById('notif-category').value,targetType,targetId});
    Toast.success('Notification sent successfully!',title);
    setTimeout(()=>location.href='notifications.html',1000);
  } catch(e){Toast.error('Could not send notification',e.message);}
}
JS;
replaceLastScript($path, $script);
