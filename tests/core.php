<?php
if (PHP_SAPI !== 'cli') { exit; }
require __DIR__.'/../core.php';
use function Portfolio\Content\{request_body,extract_text};
function check(bool $ok, string $name): void { if (!$ok) { throw new RuntimeException($name); } echo "PASS: $name\n"; }
function rejects(callable $f): bool { try { $f(); return false; } catch (InvalidArgumentException|UnexpectedValueException $e) { return true; } }
$b=request_body('Example brief','configured-model');
check($b['store']===false && $b['max_output_tokens']===600 && $b['input']==='Example brief','bounded provider request');
check(rejects(fn()=>request_body(' ','model')),'empty brief rejected');
check(rejects(fn()=>request_body(str_repeat('a',4001),'model')),'oversized brief rejected');
$r=['status'=>'completed','output'=>[['type'=>'message','role'=>'assistant','content'=>[['type'=>'output_text','text'=>'Draft']]]]];
check(extract_text($r)==='Draft','completed text extracted');
check(rejects(fn()=>extract_text(['status'=>'incomplete','output'=>[]])),'incomplete response rejected');
check(rejects(fn()=>extract_text(['status'=>'completed','output'=>[]])),'empty response rejected');
$r['output'][0]['content'][]=['type'=>'refusal','refusal'=>'Not available'];
check(rejects(fn()=>extract_text($r)),'refusal rejected');
