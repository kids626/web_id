<?php
header('Content-Type: text/html; charset=UTF-8');

// #region 基本資料與工具
$letterToCode = [
	'A' => 10, 'B' => 11, 'C' => 12, 'D' => 13, 'E' => 14, 'F' => 15,
	'G' => 16, 'H' => 17, 'I' => 34, 'J' => 18, 'K' => 19, 'L' => 20,
	'M' => 21, 'N' => 22, 'O' => 35, 'P' => 23, 'Q' => 24, 'R' => 25,
	'S' => 26, 'T' => 27, 'U' => 28, 'V' => 29, 'W' => 32, 'X' => 30,
	'Y' => 31, 'Z' => 33,
];

$letterToName = [
	'A' => '臺北市', 'B' => '臺中市', 'C' => '基隆市', 'D' => '臺南市', 'E' => '高雄市', 'F' => '新北市',
	'G' => '宜蘭縣', 'H' => '桃園市', 'I' => '嘉義市', 'J' => '新竹縣', 'K' => '苗栗縣', 'L' => '臺中縣',
	'M' => '南投縣', 'N' => '彰化縣', 'O' => '新竹市', 'P' => '雲林縣', 'Q' => '嘉義縣', 'R' => '臺南縣',
	'S' => '高雄縣', 'T' => '屏東縣', 'U' => '花蓮縣', 'V' => '臺東縣', 'W' => '金門縣', 'X' => '澎湖縣',
	'Y' => '陽明山管理局', 'Z' => '連江縣',
];

function generateTaiwanId(?string $prefLetter, ?int $genderDigit, array $letterToCode): string {
	$letters = array_keys($letterToCode);
	if ($prefLetter === null || !isset($letterToCode[$prefLetter])) {
		$prefLetter = $letters[random_int(0, count($letters) - 1)];
	}
	if ($genderDigit !== 1 && $genderDigit !== 2) {
		$genderDigit = random_int(1, 2);
	}

	$randomDigits = [];
	for ($i = 0; $i < 7; $i++) {
		$randomDigits[] = random_int(0, 9);
	}

	$code = $letterToCode[$prefLetter];
	$x = intdiv($code, 10);
	$y = $code % 10;

	$sum = 0;
	$sum += $x * 1;
	$sum += $y * 9;
	$sum += $genderDigit * 8;
	$weights = [7, 6, 5, 4, 3, 2, 1];
	for ($i = 0; $i < 7; $i++) {
		$sum += $randomDigits[$i] * $weights[$i];
	}

	$checksum = (10 - ($sum % 10)) % 10;
	return $prefLetter . $genderDigit . implode('', $randomDigits) . $checksum;
}
// #endregion

// #region 讀取請求參數
$cityParam = isset($_GET['city']) ? strtoupper(trim($_GET['city'])) : 'RANDOM';
$genderParam = isset($_GET['gender']) ? trim($_GET['gender']) : 'RANDOM';
$countParam = isset($_GET['count']) ? intval($_GET['count']) : 1;
$formatParam = isset($_GET['format']) ? strtolower(trim($_GET['format'])) : 'html';

if ($countParam < 1) { $countParam = 1; }
if ($countParam > 1000) { $countParam = 1000; }

$prefLetter = $cityParam === 'RANDOM' ? null : $cityParam;
$genderDigit = ($genderParam === '1' || $genderParam === '2') ? intval($genderParam) : null;
// #endregion

// #region 產生結果
$results = [];
for ($i = 0; $i < $countParam; $i++) {
	$results[] = generateTaiwanId($prefLetter, $genderDigit, $letterToCode);
}

if ($formatParam === 'json') {
	header('Content-Type: application/json; charset=UTF-8');
	echo json_encode([
		'count' => $countParam,
		'city' => $prefLetter,
		'gender' => $genderDigit,
		'items' => $results,
	], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
	exit;
}
// #endregion
?>
<!doctype html>
<html lang="zh-Hant">
<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title>台灣身分證號產生器</title>
	<style>
		:root{--bg:#f7f7fb;--text:#1f2328;--muted:#6e7781;--border:#d0d7de;--primary:#2563eb;--primary-hover:#1d4ed8;--card:#fff}
		*{box-sizing:border-box}
		body{font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Noto Sans TC","Helvetica Neue",Arial,"Apple Color Emoji","Segoe UI Emoji";margin:0;color:var(--text);background:var(--bg)}
		.container{max-width:960px;margin:24px auto;padding:0 16px}
		.card{background:var(--card);border:1px solid var(--border);border-radius:12px;padding:20px;box-shadow:0 1px 2px rgba(0,0,0,.04)}
		.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}
		.field{display:flex;flex-direction:column;gap:6px}
		.inline{display:flex;gap:12px;flex-wrap:wrap;align-items:center}
		label{font-weight:600}
		select,input[type="number"]{padding:8px 10px;border:1px solid var(--border);border-radius:8px;background:#fff}
		.btn-primary{padding:10px 14px;border:1px solid var(--primary);background:var(--primary);color:#fff;border-radius:8px;cursor:pointer}
		.btn-primary:hover{background:var(--primary-hover);border-color:var(--primary-hover)}
		.hint{grid-column:1/-1;color:var(--muted)}
		.result{margin-top:16px}
		.result-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:8px}
		.badge{display:inline-block;background:#eef2ff;color:#4338ca;border:1px solid #c7d2fe;border-radius:999px;padding:2px 8px;font-size:12px;vertical-align:middle}
		.result-actions{display:flex;gap:8px;align-items:center}
		#copyBtn{padding:8px 12px;border:1px solid var(--border);background:#f6f8fa;border-radius:8px;cursor:pointer}
		#copyBtn:hover{background:#eef1f4}
		textarea{width:100%;height:240px;padding:10px;border:1px solid var(--border);border-radius:8px;background:#fff;font-family:ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,"Liberation Mono","Courier New",monospace}
		.small{color:var(--muted);font-size:12px}
		@media (max-width: 720px){
			.form-grid{grid-template-columns:1fr}
		}
	</style>
</head>
<body>
	<div class="container">
		<div class="card">
			<h2 style="margin-top:0">台灣身分證號產生器</h2>
			<form method="get" class="form-grid">
				<div class="field">
					<label for="city">縣市字首</label>
					<select id="city" name="city">
						<option value="RANDOM" <?php echo ($cityParam==='RANDOM')?'selected':''; ?>>隨機</option>
						<?php foreach ($letterToName as $k => $v): ?>
							<option value="<?php echo htmlspecialchars($k); ?>" <?php echo ($cityParam===$k)?'selected':''; ?>><?php echo htmlspecialchars($k . ' - ' . $v); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="field">
					<label>性別</label>
					<div class="inline">
						<label><input type="radio" name="gender" value="RANDOM" <?php echo ($genderParam==='RANDOM')?'checked':''; ?>> 隨機</label>
						<label><input type="radio" name="gender" value="1" <?php echo ($genderParam==='1')?'checked':''; ?>> 男（1）</label>
						<label><input type="radio" name="gender" value="2" <?php echo ($genderParam==='2')?'checked':''; ?>> 女（2）</label>
					</div>
				</div>
				<div class="field">
					<label for="count">筆數</label>
					<div class="inline">
						<input id="count" type="number" min="1" max="1000" name="count" value="<?php echo htmlspecialchars((string)$countParam); ?>" />
						<button type="submit" class="btn-primary">產生</button>
					</div>
				</div>
				<div class="hint small">提示：在網址加上 <code>&format=json</code> 可回傳 JSON。</div>
			</form>

			<div class="result">
				<div class="result-header">
					<h3>結果 <span class="badge"><?php echo count($results); ?></span></h3>
					<div class="result-actions">
						<button id="copyBtn" type="button">複製結果</button>
						<span id="copyMsg" class="small" aria-live="polite"></span>
					</div>
				</div>
				<textarea id="resultText" readonly><?php echo htmlspecialchars(implode("\n", $results)); ?></textarea>
			</div>
		</div>
	</div>

	<!-- #region 檢核說明（僅說明，不影響功能）
	公式：首字母對應兩碼 XY，權重：X*1 + Y*9 + 第2碼*8 + 第3碼*7 + 第4碼*6 + 第5碼*5 + 第6碼*4 + 第7碼*3 + 第8碼*2 + 第9碼*1 + 第10碼*1，模10為0。
	-->

	<script>
	(function(){
		var btn = document.getElementById('copyBtn');
		if(!btn) return;
		btn.addEventListener('click', function(){
			var ta = document.getElementById('resultText');
			var msg = document.getElementById('copyMsg');
			if(!ta) return;
			var text = ta.value || '';
			navigator.clipboard.writeText(text).then(function(){
				if(msg){ msg.textContent = '已複製'; setTimeout(function(){ msg.textContent=''; }, 1600); }
			}).catch(function(){
				try{
					ta.select();
					document.execCommand('copy');
					if(msg){ msg.textContent = '已複製'; setTimeout(function(){ msg.textContent=''; }, 1600); }
				}catch(e){ if(msg){ msg.textContent = '複製失敗'; } }
			});
		});
	})();
	</script>
</body>
</html>

