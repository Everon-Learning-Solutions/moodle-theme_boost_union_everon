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
 * Theme Everon - Language pack
 *
 * @package    theme_boost_union_everon
 * @copyright  2023 Daniel Poggenpohl <daniel.poggenpohl@fernuni-hagen.de> and Alexander Bias <bias@alexanderbias.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

// Let codechecker ignore some sniffs for this file as it is perfectly well ordered, just not alphabetically.
// phpcs:disable moodle.Files.LangFilesOrdering.UnexpectedComment
// phpcs:disable moodle.Files.LangFilesOrdering.IncorrectOrder

// General.
$string['pluginname'] = 'Everon';
$string['choosereadme'] = 'Everon は Project Theme 向けの Boost Union 子テーマです。標準の Union の外観に加え、アクセシビリティツールバー、Launch Pad、フォーカスモード、マイコースレイアウト、ダッシュボードレイアウトなどのオプション機能を提供します。';
$string['configtitle'] = 'Everon';
$string['settingsoverview_buc_desc'] = 'Everon は Project Theme 向けの Boost Union 子テーマです。Union の外観／コンテンツ設定を優先してください。Everon はアクセシビリティツールバー、Launch Pad ショートカット、フォーカスモード、マイコースのカードレイアウト、ダッシュボードレイアウトなどの機能を追加します。';

// Settings: General settings tab.
// ... Section: Inheritance.
$string['inheritanceheading'] = '継承';
$string['inheritanceinherit'] = '継承';
$string['inheritanceduplicate'] = '複製';
$string['inheritanceoptionsexplanation'] = 'ほとんどの場合、継承で問題ありません。ただし、Boost Union に不完全なコードが統合され、特定の Boost Union 機能で単純な SCSS 継承が妨げられることがあります。Everon でも動作しないように見える Boost Union 機能の問題に遭遇した場合は、この設定を「複製」に切り替えてみてください。それで解決する場合は、Github で問題を報告してください（報告方法の詳細は README.md ファイルを参照）。';
// ... ... Setting: Pre SCSS inheritance setting.
$string['prescssinheritancesetting'] = 'Pre SCSS の継承';
$string['prescssinheritancesetting_desc'] = 'この設定で、Boost Union の pre SCSS コードを継承するか複製するかを制御します。';
// ... ... Setting: Extra SCSS inheritance setting.
$string['extrascssinheritancesetting'] = 'Extra SCSS の継承';
$string['extrascssinheritancesetting_desc'] = 'この設定で、Boost Union の extra SCSS コードを継承するか複製するかを制御します。';

/**************************************************************
 * EXTENSION POINT:
 * Add your language strings for your settings here.
 *************************************************************/

// Settings: Accessibility tab (ported from theme_custom).
$string['accessibilitytab'] = 'アクセシビリティ';
$string['accessibilityheading'] = 'アクセシビリティツールバー';
$string['accessibilityheading_desc'] = '各ユーザーがコンテンツ、色、支援ツールを調整できるナビバーユーティリティです。設定はブラウザ（localStorage）に保存され、Moodle のユーザー設定には保存されません。';
$string['enableaccessibilitytool'] = 'アクセシビリティツールバーを有効にする';
$string['enableaccessibilitytool_desc'] = '上部ナビバー（通知／メッセージの隣）にアクセシビリティアイコンを表示し、ツールバーを読み込みます。デフォルト: はい。';
$string['activityiconfiltersheading'] = '活動アイコン';
$string['activityiconfiltersheading_desc'] = 'Safari 向けの用途別カラーフィルタ（ページ内の SVG defs）と、Boost ダークモード用の明るい monologo フィルタです。ブランドアイコンはフィルタしません。aimassign の monologo は着色対象外です。';
$string['enableactivityiconfilters'] = '活動アイコンフィルタ';
$string['enableactivityiconfilters_desc'] = '有効にすると、コアの monologo とファイルアイコンに Safari 向け用途別カラーフィルタを読み込み、Boost ダークモード（`data-bs-theme="dark"`）では明るい／白の monologo フィルタを強制します。デフォルト: はい。';
$string['accessibilitymenu'] = 'アクセシビリティオプション';
$string['a11ycontentadjustments'] = 'コンテンツ調整';
$string['a11ycoloradjustments'] = '色の調整';
$string['a11ytools'] = 'ツール';
$string['a11yadjustfontsize'] = 'フォントサイズを調整';
$string['a11ydecreasefont'] = 'フォントサイズを小さくする';
$string['a11yincreasefont'] = 'フォントサイズを大きくする';
$string['a11yhighlighttitle'] = 'タイトルを強調';
$string['a11yhighlightlinks'] = 'リンクを強調';
$string['a11ydyslexiafont'] = 'ディスレクシア用フォント';
$string['a11yletterspacing'] = '文字間隔';
$string['a11ylineheight'] = '行の高さ';
$string['a11yfontweight'] = 'フォントの太さ';
$string['a11ydarkcontrast'] = 'ダークコントラスト';
$string['a11ylightcontrast'] = 'ライトコントラスト';
$string['a11yhighcontrast'] = 'ハイコントラスト';
$string['a11yhighsaturation'] = '高彩度';
$string['a11ylowsaturation'] = '低彩度';
$string['a11ymonochrome'] = 'モノクロ';
$string['a11ycolourmode'] = 'カラーモード';
$string['a11ycolourmodedark'] = 'ダーク';
$string['a11ycolourmodelight'] = 'ライト';
$string['a11ycolourmodesystem'] = 'システム';
$string['a11yreadingguide'] = '読書ガイド';
$string['a11ystopanimations'] = 'アニメーションを停止';
$string['a11ybigcursor'] = '大きなカーソル';
$string['a11yresetall'] = 'すべてのアクセシビリティ設定をリセット';

// Settings: Launch Pad tab.
$string['launchpadtab'] = 'Launch Pad';
$string['launchpadheading'] = 'Launch Pad';
$string['launchpadheading_desc'] = '権限に応じた組み込みショートカットやカスタムロールリンクパックを開くナビバーアイコンです。「組み込みタイル」モード（デフォルト）では、インストール済み機能に対するショートカットを各ユーザーの権限に応じて自動表示します（MuTMS サイトではテナント別およびグローバルタイルを含む）。「カスタムロールリンクのみ」では JSON パックのみで管理します。Launch Pad が無効またはアクセス可能なリンクがない場合、アイコンは非表示になります。';
$string['enablelaunchpad'] = 'Launch Pad を有効にする';
$string['enablelaunchpad_desc'] = 'ユーザーにアクセス可能なリンクが少なくとも 1 つある場合、上部ナビバー（アクセシビリティツールの後、ユーザーメニューの前）に Launch Pad アイコンを表示します。デフォルト: いいえ。';
$string['launchpadmode'] = 'Launch Pad モード';
$string['launchpadmode_desc'] = 'Launch Pad のリンク構成方法を選択します。「組み込みタイル」モードでは、下の有効なタイルからインストール済みプラグインとユーザーの権限（サイト管理者、および MuTMS サイトのテナント管理者）に応じて自動生成され、他のロールパックが追加されます。「カスタムロールリンクのみ」モードでは、下の JSON ロールリンクパックのみが使用されます。';
$string['launchpadmode_builtin'] = '組み込みタイル（権限対応）＋カスタムロールリンク';
$string['launchpadmode_custom'] = 'カスタムロールリンクのみ';
$string['launchpadbuiltintiles'] = '組み込み Launch Pad タイル';
$string['launchpadbuiltintiles_desc'] = '「組み込みタイル」モードが有効なときに表示可能な組み込みタイルを選択します。このサイトにインストールされている機能のタイルのみが一覧表示されます。各タイルは常に現在のユーザーの権限（および MuTMS サイトのアクティブなテナント）に対してチェックされます。';
$string['launchpadmenu'] = 'Launch pad';
$string['launchpadlinks_help'] = '<code>label</code>、<code>url</code>（<code>/admin/search.php</code> のようなサイト相対パス）、任意の <code>icon</code>（Font Awesome クラス、例: <code>fa-cog</code>）を持つオブジェクトの JSON 配列です。外部 URL は v1 では拒否されます。Example:<br><pre>[
  {"label": "Site administration", "url": "/admin/search.php", "icon": "fa-cog"},
  {"label": "Users", "url": "/admin/user.php", "icon": "fa-user"}
]</pre>';
$string['launchpadlinks_siteadmin'] = 'リンク: サイト管理者';
$string['launchpadlinks_siteadmin_desc'] = 'ユーザーがサイト管理者のときに表示されます（<code>is_siteadmin()</code>）。';
$string['launchpadlinks_manager'] = 'リンク: マネージャ';
$string['launchpadlinks_manager_desc'] = 'レガシー MVP 設定（可能な場合はマネージャロールパックに移行されます）。';
$string['launchpadlinks_authenticated'] = 'リンク: 認証済みユーザ';
$string['launchpadlinks_authenticated_desc'] = 'ゲスト以外のログイン済みユーザ全員向けのフォールバックです。siteadmin とロールパックの後にマージされます。';

$string['launchpadrolelinks'] = 'ロールリンクパック';
$string['launchpadrolelinks_desc'] = 'ロールごとの JSON リンクリストを設定します。「組み込みタイル」モードでは、上の組み込みタイルがサイト管理者（および MuTMS サイトのテナント管理者）のショートカットを管理し、ここのサイト管理者パックは無効になります。追加した他のロールパックは末尾に追加されます（URL で重複排除）。「カスタムロールリンクのみ」モードでは、これらの JSON パック（サイト管理者を含む）のみが Launch Pad を構成します。';
$string['launchpadbuiltinpacks'] = '組み込みパック';
$string['launchpadconfiguredroles'] = '設定済みパック';
$string['launchpadaddrole'] = 'ロールを追加';
$string['launchpadremoverole'] = '削除';
$string['launchpadchooserole'] = 'ロールを選択…';
$string['launchpadlinks_role'] = 'リンク: {$a}';
$string['launchpadrolemissing'] = 'ロール #{$a}（欠落）';
$string['launchpadrolemapinvalid'] = 'Launch Pad のロールリンクは、パックキーをリンク配列にマッピングする JSON オブジェクトである必要があります。';

$string['launchpadjsoninvalid'] = 'Launch Pad リンクは、それぞれ空でない label と url を持つオブジェクトの JSON 配列である必要があります。';
$string['launchpad_section_global'] = 'グローバル';
$string['launchpad_tile_prefix_primary'] = 'メイン: {$a}';
$string['launchpad_tile_prefix_global'] = 'グローバル: {$a}';
$string['launchpad_item_appearance'] = 'アピアランス';
$string['launchpad_item_browseusers'] = 'ユーザ一覧を表示';
$string['launchpad_item_managecourses'] = 'コースおよびカテゴリの管理';
$string['launchpad_item_plugins'] = 'プラグイン概要';
$string['launchpad_item_performance'] = 'パフォーマンス概要';
$string['launchpad_item_debugging'] = 'デバッグ';
$string['launchpad_item_tasks'] = 'スケジュールタスク';
$string['launchpad_item_certifications'] = '認定';
$string['launchpad_item_customreports'] = 'カスタムレポート';
$string['launchpad_item_dynamicrules'] = '動的ルール';
$string['launchpad_item_orgstructure'] = '組織構造';
$string['launchpad_item_programs'] = 'プログラム';
$string['launchpad_item_users'] = 'ユーザ';
$string['launchpad_item_catalogue'] = 'カタログ';
$string['launchpad_item_customhomepages'] = 'カスタムホームページ';
$string['launchpad_item_alltenants'] = 'すべてのテナント';
$string['launchpad_item_allusers'] = 'すべてのユーザ';
$string['launchpad_item_certificates'] = '証明書';
$string['launchpad_item_courses'] = 'コース';
$string['launchpad_item_custompages'] = 'カスタムページ';

// Settings: Focus Mode tab (ported from theme_custom course focus).
$string['focusmodetab'] = 'フォーカスモード';
$string['focusmodeheading'] = 'フォーカスモード';
$string['focusmodeheading_desc'] = 'コースコンテンツページ、ダッシュボード（/my/）、マイコース（/my/courses.php）、MuTMS カスタムホームページ上のフローティングコントロールで、セカンダリナビゲーションとドロワーを非表示にし、メインコンテンツを広げます。設定はコースまたはページごとにブラウザ（localStorage）に保存されます。';
$string['enablefocusmode'] = 'フォーカスモードを有効にする';
$string['enablefocusmode_desc'] = 'コースホーム、セクション、活動ページに加え、ダッシュボード（/my/）、マイコース（/my/courses.php）、MuTMS カスタムホームページにフォーカスモードボタン（右下）を表示します。デフォルト: はい。';
$string['focusmodeenable'] = 'フォーカスモード';
$string['focusmodedisable'] = 'フォーカスモードを終了';
$string['focusmodenotice'] = 'フォーカスモードがオンです。右下の × をクリックしてオフにしてください。';


// Settings: User menu tiles tab.
$string['usermenutab'] = 'ユーザメニュー';
$string['usermenuheading'] = 'ユーザメニュータイル';
$string['usermenuheading_desc'] = 'プロフィールのユーザメニューを Launch Pad 風のタイルグリッドに再スタイルします（同じ Boost の遷移先）。パネルの外観はすでにアクセシビリティ／Launch Pad と一致しています。オフにすると縦のリンク一覧のままになります。';
$string['enableusermenutiles'] = 'ユーザメニュータイルを有効にする';
$string['enableusermenutiles_desc'] = 'プロフィールのユーザメニュー項目を Font Awesome アイコン付きの 3 列タイルグリッドとして表示します。デフォルト: はい。縦一覧にする場合は「いいえ」に設定してください。';
$string['usermenumenu'] = 'ユーザメニュー';

// Settings: Compact navbar tab.
$string['navbartab'] = 'ナビバー';
$string['navbarheading'] = 'コンパクトナビバー';
$string['navbarheading_desc'] = 'ややコンパクトなトップバー、より明確なアクティブリンクの下線、一貫したユーティリティアイコンのヒット領域。サイトロゴとブランドカラーは Boost Union → 外観（マルチクライアントパス）のままです。ログインレイアウトは変更されません（Boost Union ログインのみ）。';
$string['enablecompactnavbar'] = 'コンパクトナビバーを有効にする';
$string['enablecompactnavbar_desc'] = 'ログイン以外のすべてのページにコンパクトナビバーの外観を適用します。デフォルト: はい。オフにすると標準の Boost Union ナビバー高さを使用します。';

// Settings: My Courses tab (block_myoverview card layout skin).
$string['mycoursestab'] = 'マイコース';
$string['mycoursesheading'] = 'マイコースレイアウト';
$string['mycoursesheading_desc'] = 'マイコースページ（/my/courses.php）のオプションのカードグリッドスキンです。Moodle / Boost Union のデフォルト幅を使用します（フォーカスモードで拡張可能）。標準のコース概要ブロックにスキンを適用します — 置き換えではありません。検索、グループ化、並べ替え、表示モードはコア Moodle のままです。';
$string['enablemycourseslayout'] = 'マイコースレイアウトを有効にする';
$string['enablemycourseslayout_desc'] = 'レスポンシブなカードグリッド（デフォルト幅では 1〜3 列、フォーカスモードでは最大 5 列）を表示し、カードを再スタイルします（影、画像上の円形進捗、画像上の星）。デフォルト: はい。';

// Settings: My Courses stats strip.
$string['mycoursesstatsheading'] = 'マイコース統計';
$string['mycoursesstatsheading_desc'] = '現在のユーザ向けにマイコース（/my/courses.php）上部に表示するオプションの統計ストリップです: 登録、完了、バッジ、証明書。各パネルは個別に有効にできます。';
$string['enablemycoursesstats'] = 'マイコース統計を有効にする';
$string['enablemycoursesstats_desc'] = 'マイコースのコース概要の上に統計ストリップを表示します。デフォルト: はい。';
$string['mycoursesstatsenrolments'] = '登録パネルを表示';
$string['mycoursesstatsenrolments_desc'] = '現在のユーザの進行中のアクティブコース数。デフォルト: はい。';
$string['mycoursesstatscompletions'] = '完了パネルを表示';
$string['mycoursesstatscompletions_desc'] = '現在のユーザが完了したコース数。デフォルト: はい。';
$string['mycoursesstatsbadges'] = 'バッジパネルを表示';
$string['mycoursesstatsbadges_desc'] = '現在のユーザに授与されたバッジ数。デフォルト: はい。';
$string['mycoursesstatscertificates'] = '証明書パネルを表示';
$string['mycoursesstatscertificates_desc'] = '現在のユーザに授与された証明書数（インストール済みの場合は tool_certificate または mod_customcert、それ以外は 0）。デフォルト: はい。';
$string['mycoursesstatsaria'] = 'マイコース統計';
$string['mycoursesstatsenrolmentstitle'] = '登録';
$string['mycoursesstatsenrolmentssub'] = '{$a} 件の進行中コース';
$string['mycoursesstatscompletionstitle'] = '完了';
$string['mycoursesstatscompletionssub'] = '{$a} 件の完了コース';
$string['mycoursesstatsbadgestitle'] = 'バッジ';
$string['mycoursesstatsbadgessub'] = '{$a} 件授与';
$string['mycoursesstatscertificatestitle'] = '証明書';
$string['mycoursesstatscertificatessub'] = '{$a} 件授与';

// Settings: Dashboard tab (wider shell + shared Course overview cards on /my/).
$string['dashboardtab'] = 'ダッシュボード';
$string['dashboardheading'] = 'ダッシュボードレイアウト';
$string['dashboardheading_desc'] = '/my/ 上のオプションのダッシュボードカードグリッドおよびブロック表面スキンです。Moodle / Boost Union のデフォルト幅を使用し（フォーカスモードで拡張可能）、マイコースとコース概要カードの外観を共有します。列レイアウト（右側のカレンダー／今後のイベント）は Boost Union Outside（右）を使用します — フィーリング → ブロックで設定してください。';
$string['enabledashboardlayout'] = 'ダッシュボードレイアウトを有効にする';
$string['enabledashboardlayout_desc'] = 'ダッシュボードにマイコースと同じコース概要カードの外観を適用します（デフォルト幅では 1〜3 列、フォーカスモードでは 4 列）。また、タイムライン／カレンダー／今後のブロック表面を統一し、空の状態を穏やかに揃えます。デフォルト: はい。右列には Boost Union Outside（右）を別途有効にしてください。';
$string['dashboardsurfacesnote'] = 'ダッシュボードレイアウトが有効な場合、Everon は共有ブロック表面トークン（ソフトな境界線、半径、影）と、より落ち着いたタイムライン／今後の空状態スタイルも適用し、補助ブロックがコースカードと揃うようにします。';

// Settings: MuTMS tab.
$string['mutmstab'] = 'MuTMS';
$string['mutmsheading'] = 'MuTMS 互換';
$string['mutmsheading_desc'] = 'このサイトの MuTMS プラグイン一式（プログラム、認定、カタログ、カスタムホーム、マルチテナントの外観、関連ツール）と Everon を協調させる任意のブリッジです。テーマ CSS と設定のミラーを優先し、MuTMS プラグインのコードはフォークしません。';
$string['enablemutmscompatibility'] = 'MuTMS 互換を有効にする';
$string['enablemutmscompatibility_desc'] = 'はいにすると、（1）Everon／Boost のカラーモードで MuTMS 表面 CSS を読み込み、（2）カスタムホーム（tool_muhome）をダッシュボードレイアウトの外観から外し、（3）テナントの Boost 外観（ブランド色、SCSS、サイトとログインの背景）を Everon にミラーしてテナントごとのテーマ CSS キャッシュを破棄し、（4）Boost Union の Flavour を MuTMS テナントに適用できるようにします（この MuTMS タブの下で対応付け）。Flavour のロゴが勝たない場合は細い MuTMS ロゴ／ファビコンを代替に使います。forcelogin により Flavour の Look ファイルがリダイレクトされるゲストのログインページも含みます。デフォルト: いいえ。MuTMS プラグインのインストール後にオンにしてください。';
$string['flavourtenantspage'] = 'テナント Flavour';
$string['flavourtenantsheading'] = 'Flavour を MuTMS テナントに適用する';
$string['flavourtenantsheading_desc'] = 'ここで Boost Union の Flavour を MuTMS テナントに対応付けます。照合が有効なのは MuTMS 互換がオンの間だけです。';
$string['flavourtenantsmap'] = 'Flavour とテナントの対応';
$string['flavourtenantsmap_desc'] = '各 Flavour で「テナントに適用」を選び、照合する MuTMS テナントを選択します。';
$string['flavourtenantssettingalert'] = 'Flavour の Look 素材（ロゴ、ファビコン、SCSS、関連コントロール）は Boost Union の Flavour 内で設定します。';
$string['flavourtenantssettingmodal'] = '<strong>Flavours</strong><br />Boost Union の Flavour は、文脈にブランドを付ける Look 素材（ロゴ、ファビコン、SCSS、関連コントロール）を保持します。この MuTMS タブでは、各 Flavour をどの MuTMS テナントに適用するかだけを選びます。「Manage flavours」アイコンをクリックすると Boost Union の Flavour 概要が開き、Flavour を作成または編集できます。';
$string['flavourtenantsmapinvalid'] = '送信データが無効なため、Flavour とテナントの対応を保存できませんでした。';
$string['flavourtenantsintro'] = '各 Boost Union Flavour について、MuTMS テナントがアクティブなときに適用するかを選びます。照合はカテゴリおよびコーホートと同じ Flavour の並び順を使います（最初の一致が優先）。1 つの Flavour 内では、カテゴリ、コーホート、テナントの順に確認します。カテゴリページでカテゴリ Flavour よりテナント全体の Flavour を優先したい場合は、Flavours 一覧でより上に置いてください。';
$string['flavourapplytotenants'] = 'テナントに適用';
$string['flavourapplytotenants_help'] = 'はいのとき、選択した MuTMS テナントのいずれかがアクティブテナント（セッション切替、強制テナント、またはテナントメンバー）である間、この Flavour は照合できます。Everon の MuTMS 互換がオンである必要があります。';
$string['flavourtenants'] = 'テナント';
$string['flavourtenants_help'] = '「テナントに適用」がはいのときに、この Flavour を適用する MuTMS テナントです。';
$string['flavourtenantsneedcompat'] = 'Everon の MuTMS 互換はオフです。この MuTMS タブの上で有効にするまで、テナント Flavour の照合は無効のままです。';
$string['flavourtenantsneedmutenancy'] = 'このサイトでは MuTMS マルチテナント（tool_mutenancy）が有効ではありません。';
$string['flavourtenantsnone'] = 'Boost Union の Flavour はまだありません。Boost Union → Flavours で Flavour を作成してから、ここに戻ってテナントに対応付けてください。';
$string['flavourtenantstenantsnone'] = 'アクティブな MuTMS テナントは見つかりませんでした。';

// Status check: Boost Union child-theme flavour callbacks.
$string['checkflavourhookok'] = 'Boost Union の Flavour は子テーマのコールバックを呼び出し、Everon はそれを実装しています。';
$string['checkflavourhookok_details'] = 'テナントに対応付けた Flavour は theme_boost_union_everon_extend_flavour_cache_key と theme_boost_union_everon_flavour_applies を通じて適用されます。Everon は flavourslib.php を書き換えません。';
$string['checkflavourhookmissing'] = 'Boost Union の flavourslib.php は子テーマの Flavour コールバックを呼び出していません。';
$string['checkflavourhookmissing_details'] = 'Moodle の public ルートから、theme/boost_union_everon/patches/upstream/boost-union-flavour-callbacks.patch を theme/boost_union/flavours/flavourslib.php に一度だけ適用し、キャッシュを破棄してください。退役した patches/boost_union-flavour-tenant-hook.patch は適用しないでください。';
$string['checkflavourhooklegacy'] = 'Boost Union の flavourslib.php には、退役した Everon ローカルフックがまだ含まれています。';
$string['checkflavourhooklegacy_details'] = 'Everon 専用のブロックを patches/upstream/boost-union-flavour-callbacks.patch に置き換えてください。両方を残さないでください。Everon はこのファイルを書き換えません。';
$string['checkflavourhookmissingbu'] = 'Boost Union の flavourslib.php が見つかりませんでした。';
$string['checkflavourhookmissingbu_details'] = 'Everon の MuTMS テナント Flavour を適用する前に、theme_boost_union をインストールしてください。';

// Privacy API.
$string['privacy:metadata'] = 'Everon テーマはユーザーに関する個人データを一切保存しません。アクセシビリティとフォーカスモードの設定はブラウザにのみ保存されます。Launch Pad リンク、マイコースレイアウト、マイコース統計、ダッシュボードレイアウト、コンパクトナビバーはサイト全体の管理設定です。';
