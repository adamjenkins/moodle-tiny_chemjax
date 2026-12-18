<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Japanese language strings for ChemJax TinyMCE plugin.
 *
 * @package    tiny_chemjax
 * @copyright  2018 Kenichi Miura (miura-k@tokyo-kasei.ac.jp)
 * @copyright  2026 Adam Jenkins <adam@wisecat.net>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['chemjax:use'] = 'ChemJax 数式ダイアログの使用';
$string['dialogtitle'] = 'ChemJax 構造式';
$string['formulalabel'] = '分子式:';
$string['help_intro'] = 'ChemJax は、\cjx{...} コマンド内に書かれた chemfig 風の記法から化学構造式を描画します。';
$string['help_sec01_example'] = '\cjx{CH_3 -CH (-[2]CH_3) -CH_2 -C (=[:60]O) -[:-60]O -H}';
$string['help_sec01_title'] = '簡単な記述例';
$string['help_sec02_body'] = '<ul><li>必要なオプションまで指定すれば，その先は省略可能です。例えば，-[4,2] とすれば，角度と長さの倍率までを指定したことになります。途中のオプションを省略したい場合は，-[,,1,2] のように空のコンマを入れます。</li><li>結合の種類：単結合：- / 二重結合：= / 三重結合：#</li><li>改行：\\\\（例：\cjx{CH3 -CH} \\\\ \cjx{-CH_2 -C (=[:60]O) -[:-60]O -H}）</li></ul>';
$string['help_sec02_example'] = '-[角度, 長さの比, 結合元の原子番号, 結合先の原子番号]';
$string['help_sec02_title'] = '結合のオプション';
$string['help_sec03_body'] = '<ul><li>45° の倍数による指定：90° であれば [2]</li><li>絶対角度による指定：90°であれば [:90]</li><li>相対角度による指定：30°であれば [::30]</li></ul>';
$string['help_sec03_example'] = '-[2]  -[:90]  -[::30]';
$string['help_sec03_title'] = '第1オプション：角度の指定';
$string['help_sec04_example'] = '\cjx{C -C -[::20]C -[::20]C -[::20]C}';
$string['help_sec04_title'] = '相対角度指定';
$string['help_sec05_example'] = '\cjx{CH_3 -[,2]CH (-[2,1.5]CH3) -CH2^2+ -C (=[:30]O) -[:-60]O -H}';
$string['help_sec05_title'] = '第2オプション：結合の長さ倍率';
$string['help_sec06_example'] = '\cjx{CH_3CH_2 -[:-90,,3]OH}';
$string['help_sec06_title'] = '第3，第4オプション：結合原子の指定';
$string['help_sec07_example'] = '\cjx{CH_3 -CH (-[2]CH (-CH3) -[2]CH3) -CH3}';
$string['help_sec07_title'] = '枝分かれの記述';
$string['help_sec08_example'] = '\cjx{-[:-30] -[::60] (=[2]O) -[::-60] =[::60] (-[::60]) -[::-60]}';
$string['help_sec08_title'] = '炭素原子の省略';
$string['help_sec09_example'] = '\cjx{H2C (-[-2,,2,2]H2C -[0]CH2 -[2]CH2) -CH2}';
$string['help_sec09_title'] = '環状構造の記述';
$string['help_sec10_body'] = 'デュワーベンゼンの例です。';
$string['help_sec10_example'] = '\cjx{C =[6]C -[::60]C -[::60]C =[::60]C -[::60]C (-[-2,2]\phantom{X}) -[::60]\phantom{X}}';
$string['help_sec10_title'] = '複数の環状構造を持つ分子';
$string['help_sec11_example'] = '\cjx{-[:-30] =[::60] -[::60] =[::60] -[::60] =[::60]}';
$string['help_sec11_title'] = '正多角形の環状構造を持つ分子';
$string['help_sec12_body'] = '上のベンゼンを -30°回転した例です。';
$string['help_sec12_example'] = '\cjx{-[:-30,0] -[::-30] =[::60] -[::60] =[::60] -[::60] =[::60]}';
$string['help_sec12_title'] = '全体の回転角の指定';
$string['help_sec13_body'] = '<code>*6( ... )</code> は 6 員環を描きます。辺ごとに結合を 1 つ書き、その間に原子や枝を書きます。環の中の枝は自動的に外側を向きます。<code>*5</code> は 5 員環で、3〜12 員環まで使えます。';
$string['help_sec13_example'] = '\cjx{*6(-=-=(-OH)-=)}';
$string['help_sec13_title'] = '環を一度に描く';
$string['help_sec14_body'] = '星を 2 つ付けた <code>**6( ... )</code> は、環の中に円を描きます。ベンゼンのもう一つの一般的な書き方です。';
$string['help_sec14_example'] = '\cjx{**6(------)}';
$string['help_sec14_title'] = '芳香環';
$string['help_sec15_body'] = '<code>&lt;</code> は実線のくさび (手前に出る結合)、<code>&lt;:</code> は破線のくさび (奥に向かう結合) です。どちらも先に書いた原子の側が細くなります。<code>&gt;</code> と <code>&gt;:</code> は向きが逆のくさびです。';
$string['help_sec15_example'] = '\cjx{C (<[:30]OH) (<:[:150]CH_3) (-[:-90]H) -[:0]COOH}';
$string['help_sec15_title'] = '立体化学: くさび形の結合';
$string['helpbutton'] = '記法ヘルプ';
$string['helptitle'] = 'ChemJaxの書き方';
$string['insert'] = '挿入';
$string['lookupbutton'] = '検索';
$string['lookupfailed'] = 'PubChem に接続できませんでした。接続を確認してもう一度お試しください。';
$string['lookupfound'] = '{$a->iupac} ({$a->formula})、PubChem CID {$a->cid}。下の記法を編集するか、そのまま挿入してください。';
$string['lookuphelp'] = '化合物名を入力してください (aspirin、caffeine、glucose など、英語名)。構造は米国国立医学図書館の無料データベース PubChem から作図されます。ブラウザが入力した名前を PubChem に送信します。その際、通常のウェブアクセスと同じく、IP アドレスとこのサイトのアドレスも PubChem に伝わります。';
$string['lookuplabel'] = '化合物を検索';
$string['lookupnotfound'] = 'PubChem に「{$a->name}」という化合物はありません。';
$string['lookupplaceholder'] = '例: aspirin';
$string['lookupsearching'] = 'PubChem で「{$a}」を検索しています...';
$string['lookuptimeout'] = 'PubChem から時間内に応答がありませんでした。しばらくしてからもう一度お試しください。';
$string['lookuptoolarge'] = 'この化合物は大きすぎて描けません。水素以外の原子が {$a->max} 個を超えています。';
$string['lookupunsupported'] = 'PubChem で「{$a->name}」が見つかりましたが、ChemJax で描ける 2 次元構造がありません。';
$string['notationlabel'] = 'ChemJax記法';
$string['pluginname'] = 'ChemJax';
$string['previewerror'] = 'まだ描画できません:';
$string['previewlabel'] = 'プレビュー';
$string['privacy:metadata:pubchem'] = '作成者が「化合物を検索」を使うと、構造を取得するためにブラウザから化合物名が PubChem (pubchem.ncbi.nlm.nih.gov) に送信されます。通常のウェブアクセスと同じく、作成者の IP アドレスとこのサイトのアドレスも伝わります。氏名、アカウント、ユーザ ID、Cookie は送信されず、何も保存されません。';
$string['privacy:metadata:pubchem:compoundname'] = '作成者が入力した化合物名。';
$string['privacy:metadata:pubchem:ipaddress'] = '作成者のブラウザの IP アドレス (通常のウェブサイトと同じく PubChem から見えます)。';
$string['privacy:metadata:pubchem:siteaddress'] = 'この Moodle サイトのアドレス (リクエストの Origin ヘッダーでブラウザが送信します)。';
$string['pubchemlookup'] = '化合物検索 (PubChem)';
$string['pubchemlookup_desc'] = 'ChemJax ダイアログに「化合物を検索」を表示します。作成者が化合物名を入力すると、PubChem から構造が作図されます。名前は作成者のブラウザから pubchem.ncbi.nlm.nih.gov (米国国立医学図書館) に送信され、通常のウェブアクセスと同じく、作成者の IP アドレスとこのサイトのアドレスも伝わります。外部サービスに接続してはならないサイトでは無効にしてください。';
$string['snippet_abs30'] = '30° の結合';
$string['snippet_benzene'] = 'ベンゼン環';
$string['snippet_branch'] = '枝分かれ（カーソルは括弧の中に入ります）';
$string['snippet_charge'] = '正電荷';
$string['snippet_double'] = '二重結合';
$string['snippet_down'] = '下向きの結合（270°）';
$string['snippet_rel60'] = '前の結合から 60° 回転した結合';
$string['snippet_single'] = '単結合';
$string['snippet_subscript'] = '下付き文字';
$string['snippet_triple'] = '三重結合';
$string['snippet_up'] = '上向きの結合（90°）';
$string['snippetslabel'] = 'カーソル位置に挿入';
$string['template_aceticacid'] = '酢酸';
$string['template_benzene'] = 'ベンゼン';
$string['template_cyclohexane'] = 'シクロヘキサン';
$string['template_ethane'] = 'エタン';
$string['template_ethanol'] = 'エタノール';
$string['template_methylbutanoicacid'] = '3-メチルブタン酸';
$string['template_ring'] = '環状構造の例';
$string['template_skeletal'] = '骨格式の例';
$string['template_tryptophan'] = 'トリプトファン';
$string['templateshelp'] = 'テンプレートを選ぶと、下の記法が置き換えられます。';
$string['templateslabel'] = 'テンプレート';
$string['update'] = '更新';
$string['useexample'] = 'この例を使う';
