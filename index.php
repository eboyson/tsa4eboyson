<?php
session_start();

$data_file = dirname(__FILE__) . '/storage/data.json';
$data = array('users' => array(), 'tasks' => array());
if (is_file($data_file)) {
    $saved = json_decode(file_get_contents($data_file), true);
    if (is_array($saved)) $data = array_merge($data, $saved);
}
if (count($data['users']) === 0) {
    $data['users'] = array(
        array('id'=>1,'username'=>'admin','full_name'=>'Admin User','email'=>'admin@example.com','password'=>password_hash('password', PASSWORD_DEFAULT)),
        array('id'=>2,'username'=>'claire','full_name'=>'Claire Mendoza','email'=>'claire@example.com','password'=>password_hash('password', PASSWORD_DEFAULT))
    );
}
if (count($data['tasks']) === 0) {
    $data['tasks'] = array(
        array('id'=>1,'title'=>'Prepare sales report','description'=>'Compile this week sales summary.','due_date'=>date('Y-m-d', strtotime('+2 days')),'priority'=>'high','status'=>'pending','is_archived'=>0),
        array('id'=>2,'title'=>'Review customer requests','description'=>'Check and respond to pending requests.','due_date'=>date('Y-m-d', strtotime('+4 days')),'priority'=>'medium','status'=>'pending','is_archived'=>0),
        array('id'=>3,'title'=>'Update product list','description'=>'Verify current product information.','due_date'=>date('Y-m-d', strtotime('-1 day')),'priority'=>'low','status'=>'done','is_archived'=>0)
    );
}
function save_data() { global $data, $data_file; file_put_contents($data_file, json_encode($data, JSON_PRETTY_PRINT), LOCK_EX); }
save_data();
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function url($page, $id=0) { $q = '?page=' . urlencode($page); if ($id) $q .= '&id=' . (int)$id; return $q; }
function logged_user() { return isset($_SESSION['user']) ? $_SESSION['user'] : null; }
function require_login() { if (!logged_user()) { $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI']; header('Location: ?page=login'); exit; } }
function csrf() { if (!isset($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(function_exists('random_bytes') ? random_bytes(16) : openssl_random_pseudo_bytes(16)); return $_SESSION['csrf']; }
function check_csrf() { if (!isset($_POST['csrf']) || !isset($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) { http_response_code(419); exit('Security token expired. Please go back and try again.'); } }
function redirect_page($page) { header('Location: ' . url($page)); exit; }
function flash($message) { $_SESSION['flash'] = $message; }
function take_flash() { $x = isset($_SESSION['flash']) ? $_SESSION['flash'] : ''; unset($_SESSION['flash']); return $x; }
function old($key, $default='') { return e(isset($_SESSION['old'][$key]) ? $_SESSION['old'][$key] : $default); }
function errors() { return isset($_SESSION['errors']) ? $_SESSION['errors'] : array(); }
function show_error($key) { $x=errors(); return isset($x[$key]) ? '<div class="error">'.e($x[$key]).'</div>' : ''; }
function fail_back($page, $values, $errors) { $_SESSION['old']=$values; $_SESSION['errors']=$errors; redirect_page($page); }
function find_task($id) { global $data; foreach ($data['tasks'] as $task) if ((int)$task['id'] === (int)$id) return $task; return null; }
function task_email_log($task) { $dir=dirname(__FILE__).'/storage/logs'; if(!is_dir($dir)) @mkdir($dir,0755,true); file_put_contents($dir.'/mail.log', date('c').' | TO: '.(getenv('TASK_NOTIFICATION_EMAIL') ? getenv('TASK_NOTIFICATION_EMAIL') : 'test@example.com').' | Task completed: '.$task['title'].PHP_EOL, FILE_APPEND|LOCK_EX); }
function layout($title, $content) {
    $user=logged_user(); $notice=take_flash(); unset($_SESSION['errors'],$_SESSION['old']);
    ?><!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?php echo e($title); ?></title><style>
    *{box-sizing:border-box}body{margin:0;background:#f3f6fa;color:#1f2937;font-family:Arial,sans-serif}nav{background:#12304a;padding:16px 5%;display:flex;gap:18px;flex-wrap:wrap}nav a,nav button{color:#fff;text-decoration:none;background:none;border:0;font:inherit;cursor:pointer;padding:0}.brand{font-weight:bold;margin-right:auto}main{max-width:1100px;margin:auto;padding:30px 18px}h1{color:#12304a}.card,.hero,.table{background:#fff;border-radius:12px;padding:25px;margin:18px 0;box-shadow:0 5px 18px #12304a18}.table{overflow:auto;padding:0}table{border-collapse:collapse;width:100%;min-width:650px}th,td{padding:13px;border-bottom:1px solid #e5e7eb;text-align:left}th{background:#eaf2ff}.button{display:inline-block;background:#1f6feb;color:#fff;border:0;border-radius:7px;padding:11px 16px;text-decoration:none;cursor:pointer;font-weight:bold}.secondary{background:#e8eef7;color:#12304a}.tag{background:#e8f7ee;color:#17653a;padding:4px 9px;border-radius:20px}.alert{background:#e8f7ee;padding:12px;border-radius:7px}.error{color:#b42318;font-size:.9rem}label{display:block;font-weight:bold;margin:13px 0 5px}input,textarea,select{width:100%;padding:10px;border:1px solid #cbd5e1;border-radius:7px;font:inherit}footer{text-align:center;color:#64748b;padding:25px;font-size:.9rem}</style></head><body><nav><a class="brand" href="<?php echo url('home'); ?>">Tasks for Today</a><a href="<?php echo url('home'); ?>">Welcome</a><a href="<?php echo url('tasks'); ?>">Tasks</a><a href="<?php echo url('about'); ?>">About</a><a href="<?php echo url('profile'); ?>">Profile</a><?php if($user){ ?><span style="color:#fff">Hi, <?php echo e($user['username']); ?></span><form method="post" action="<?php echo url('logout'); ?>" style="display:inline"><?php echo csrf_field(); ?><button>Log out</button></form><?php }else{ ?><a href="<?php echo url('login'); ?>">Log in</a><a href="<?php echo url('register'); ?>">Register</a><?php } ?></nav><main><?php if($notice){ ?><div class="alert"><?php echo e($notice); ?></div><?php } ?><?php echo $content; ?></main><footer>IT0049 Web System Technologies · TSA4 Tasks for Today</footer></body></html><?php
}
function csrf_field() { return '<input type="hidden" name="csrf" value="'.e(csrf()).'">'; }
function task_form($task, $editing=false) {
    $action=$editing ? url('task_update',(int)$task['id']) : url('task_store');
    $title=$editing ? old('title',$task['title']) : old('title');
    $description=$editing ? old('description',$task['description']) : old('description');
    $due=$editing ? old('due_date',$task['due_date']) : old('due_date');
    $priority=$editing ? old('priority',$task['priority']) : old('priority','medium');
    $status=$editing ? old('status',$task['status']) : old('status','pending');
    $html='<div class="card"><h1>'.($editing?'Edit':'Create').' Task</h1><form method="post" action="'.$action.'">'.csrf_field();
    $html.='<label>Title</label><input name="title" value="'.$title.'" required>'.show_error('title');
    $html.='<label>Description</label><textarea name="description" rows="4">'.$description.'</textarea>'.show_error('description');
    $html.='<label>Due date</label><input type="date" name="due_date" value="'.$due.'">'.show_error('due_date');
    $html.='<label>Priority</label><select name="priority">';
    foreach(array('low','medium','high') as $x) $html.='<option value="'.$x.'"'.($priority===$x?' selected':'').'>'.ucfirst($x).'</option>';
    $html.='</select><label>Status</label><select name="status">';
    foreach(array('pending','in_progress','done') as $x) $html.='<option value="'.$x.'"'.($status===$x?' selected':'').'>'.ucwords(str_replace('_',' ',$x)).'</option>';
    $html.='</select>'.show_error('status').'<p><button class="button">'.($editing?'Update':'Save').' Task</button> <a class="button secondary" href="'.url('tasks').'">Cancel</a></p></form></div>';
    return $html;
}

$page=isset($_GET['page']) ? $_GET['page'] : 'home';
$method=$_SERVER['REQUEST_METHOD'];
if ($method === 'POST') check_csrf();
if (in_array($page,array('task_create','task_store','task_edit','task_update','task_archive'),true)) require_login();

if ($page==='logout' && $method==='POST') { unset($_SESSION['user']); flash('You have been logged out.'); redirect_page('login'); }
if ($page==='login' && $method==='GET') { layout('Log in','<div class="card" style="max-width:500px;margin:auto"><h1>Log in</h1><p>Demo accounts use password <b>password</b>.</p><form method="post" action="'.url('login').'">'.csrf_field().'<label>Username</label><input name="username" required>'.show_error('login').'<label>Password</label><input type="password" name="password" required><p><button class="button">Log in</button> <a href="'.url('register').'">Register</a></p></form></div>'); exit; }
if ($page==='login' && $method==='POST') { global $data; $found=null; foreach($data['users'] as $u) if(strtolower($u['username'])===strtolower(trim($_POST['username']))) $found=$u; if(!$found || !password_verify($_POST['password'],$found['password'])) fail_back('login',array(),array('login'=>'Incorrect username or password.')); $_SESSION['user']=array('id'=>$found['id'],'username'=>$found['username'],'full_name'=>$found['full_name']); $go=isset($_SESSION['redirect_after_login'])?$_SESSION['redirect_after_login']:url('tasks'); unset($_SESSION['redirect_after_login']); flash('Welcome back.'); header('Location: '.$go); exit; }
if ($page==='register' && $method==='GET') { layout('Register','<div class="card" style="max-width:500px;margin:auto"><h1>Create account</h1><form method="post" action="'.url('register').'">'.csrf_field().'<label>Username</label><input name="username" required>'.show_error('username').'<label>Full name</label><input name="full_name" required>'.show_error('full_name').'<label>Email</label><input type="email" name="email">'.show_error('email').'<label>Password</label><input type="password" name="password" minlength="8" required>'.show_error('password').'<label>Confirm password</label><input type="password" name="confirmation" minlength="8" required>'.show_error('confirmation').'<p><button class="button">Register</button></p></form></div>'); exit; }
if ($page==='register' && $method==='POST') { $v=$_POST;$er=array();if(trim($v['username'])==='')$er['username']='Username is required.';if(trim($v['full_name'])==='')$er['full_name']='Full name is required.';if(strlen($v['password'])<8)$er['password']='Password must be at least 8 characters.';if($v['password']!==$v['confirmation'])$er['confirmation']='Passwords do not match.';foreach($data['users'] as $u)if(strtolower($u['username'])===strtolower(trim($v['username'])))$er['username']='Username already exists.';if($er)fail_back('register',$v,$er);$id=count($data['users'])?max(array_column($data['users'],'id'))+1:1;$data['users'][]=array('id'=>$id,'username'=>trim($v['username']),'full_name'=>trim($v['full_name']),'email'=>trim($v['email']),'password'=>password_hash($v['password'],PASSWORD_DEFAULT));save_data();flash('Registration successful. Please log in.');redirect_page('login');}
if ($page==='home') { layout('Welcome','<section class="hero"><h1>Tasks for Today</h1><p>Manage daily work with authenticated task creation, editing, completion, and soft archiving.</p><p><a class="button" href="'.url('tasks').'">View Tasks</a></p></section>'); exit; }
if ($page==='about') { layout('About','<div class="card"><h1>About</h1><p>This TSA4 application demonstrates full CRUD, authentication, validation, soft deletion with an is_archived flag, and a completion email notification using a safe log file.</p></div>'); exit; }
if ($page==='profile') { layout('Profile','<div class="card"><h1>Profile</h1><p>This page is publicly viewable. Log in to manage tasks.</p></div>'); exit; }
if ($page==='tasks') { $html='<div style="display:flex;justify-content:space-between;align-items:center"><div><h1>Tasks for Today</h1><p>Active tasks are publicly viewable.</p></div>'.(logged_user()?'<a class="button" href="'.url('task_create').'">+ Create Task</a>':'').'</div><div class="table"><table><tr><th>Title</th><th>Due</th><th>Priority</th><th>Status</th><th>Action</th></tr>';foreach($data['tasks'] as $t)if(!$t['is_archived'])$html.='<tr><td>'.e($t['title']).'</td><td>'.e($t['due_date']?$t['due_date']:'No date').'</td><td>'.e(ucfirst($t['priority'])).'</td><td><span class="tag">'.e(ucwords(str_replace('_',' ',$t['status']))).'</span></td><td><a href="'.url('task_show',$t['id']).'">View</a>'.(logged_user()?' · <a href="'.url('task_edit',$t['id']).'">Edit</a> · <form method="post" action="'.url('task_archive',$t['id']).'" style="display:inline">'.csrf_field().'<button>Archive</button></form>':'').'</td></tr>';$html.='</table></div>';layout('Tasks for Today',$html);exit;}
if ($page==='task_show') { $t=find_task(isset($_GET['id'])?$_GET['id']:0);if(!$t||$t['is_archived']){http_response_code(404);exit('Task not found.');}layout('View Task','<div class="card"><h1>'.e($t['title']).'</h1><p>'.nl2br(e($t['description'])).'</p><p><b>Due:</b> '.e($t['due_date']?$t['due_date']:'No date').' | <b>Priority:</b> '.e(ucfirst($t['priority'])).' | <b>Status:</b> '.e(ucwords(str_replace('_',' ',$t['status']))).'</p><a class="button secondary" href="'.url('tasks').'">Back</a></div>');exit;}
if ($page==='task_create') { layout('Create Task',task_form(array('title'=>'','description'=>'','due_date'=>'','priority'=>'medium','status'=>'pending'),false));exit; }
if ($page==='task_edit') { $t=find_task(isset($_GET['id'])?$_GET['id']:0);if(!$t||$t['is_archived'])exit('Task not found.');layout('Edit Task',task_form($t,true));exit; }
if ($page==='task_store' && $method==='POST') { $v=$_POST;$er=array();if(trim($v['title'])==='')$er['title']='Title is required.';if(!in_array($v['priority'],array('low','medium','high'),true))$er['priority']='Choose a valid priority.';if(!in_array($v['status'],array('pending','in_progress','done'),true))$er['status']='Choose a valid status.';if($er)fail_back('task_create',$v,$er);$id=count($data['tasks'])?max(array_column($data['tasks'],'id'))+1:1;$data['tasks'][]=array('id'=>$id,'title'=>trim($v['title']),'description'=>trim($v['description']),'due_date'=>trim($v['due_date']),'priority'=>$v['priority'],'status'=>$v['status'],'is_archived'=>0);save_data();flash('Task created successfully.');redirect_page('tasks');}
if ($page==='task_update' && $method==='POST') { $id=isset($_GET['id'])?$_GET['id']:0;$t=find_task($id);if(!$t||$t['is_archived'])exit('Task not found.');$v=$_POST;$er=array();if(trim($v['title'])==='')$er['title']='Title is required.';if($er)fail_back('task_edit',$v,$er);foreach($data['tasks'] as &$row)if((int)$row['id']===(int)$id){$row['title']=trim($v['title']);$row['description']=trim($v['description']);$row['due_date']=trim($v['due_date']);$row['priority']=$v['priority'];$row['status']=$v['status'];}unset($row);if($t['status']!=='done'&&$v['status']==='done')task_email_log($v);save_data();flash('Task updated successfully.');redirect_page('tasks');}
if ($page==='task_archive' && $method==='POST') { $id=isset($_GET['id'])?$_GET['id']:0;foreach($data['tasks'] as &$row)if((int)$row['id']===(int)$id)$row['is_archived']=1;unset($row);save_data();flash('Task archived successfully.');redirect_page('tasks');}
http_response_code(404);layout('Not Found','<div class="card"><h1>Page not found</h1></div>');
?>
