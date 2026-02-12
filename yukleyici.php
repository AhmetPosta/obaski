<?php

class yukleyici {

    public string $rootPath = "";

    function _sistemYukleSite() {
        $this->yukle("classes/base/functions/stringfonksiyonlari.php");
        $this->yukle("classes/base/functions/sistemfonksiyonlari.php");
        $this->yukle("classes/base/functions/paravematematikfonksiyonlari.php");
        $this->yukle("classes/base/functions/urlfonksiyonlari.php");
        $this->yukle("classes/base/mysql/mysqli.php");
        $this->yukle("conf/config.php");
        $this->yukle("classes/base/smarty/smartyau.php");
        $this->yukle("classes/base/functions/uye.php");
        $this->yukle("classes/base/functions/sepet.php");

        $this->confYukle();

        $this->yukle("models/urun.php");
        $this->yukle("models/muye.php");
        #.cari.
        if (sitetipver() == "cari") {
            $this->yukle("classes/base/functions/cari.php");
            $this->yukle("models/cariurun.php");
        }
        if (sitetipver() == "baski") {
            $this->yukle("classes/base/functions/baski.php");
        }
        if (sitetipver() == "enucuzfotokopi") {
            $this->yukle("classes/base/functions/enucuzfotokopi.php");
        }

        #.cari.
    }

    function _sistemYukleAdmin() {
        $this->yukle("classes/base/functions/stringfonksiyonlari.php");
        $this->yukle("classes/base/functions/sistemfonksiyonlari.php");
        $this->yukle("classes/base/functions/paravematematikfonksiyonlari.php");
        $this->yukle("classes/base/functions/urlfonksiyonlari.php");
        $this->yukle("classes/base/mysql/mysqli.php");
        $this->yukle("conf/config.php");
        $this->yukle("classes/base/smarty/smartyau.php");
        $this->confYukle();

        $this->yukle("adminer/classes/sin/sin.php");
        $this->yukle("models/urun.php");
        $this->yukle("models/muye.php");
    }

    function sistemYukleAdmin($sayfayiYukle = true) {
        global $smarty;
        global $sablon;

        $this->_sistemYukleAdmin();

        $this->yukle("adminer/classes/admin.php");
        global $site;
        $site = new admin();

        $this->sistemYukleOrtak(true);

        if (_get("act") == "cikisyap") {
            $_SESSION["iduyead"] = -888;
            unset($_SESSION["iduyead"]);
        }

        $GLOBALS["ckeklendi"] = false;
        $GLOBALS["multiselectlisteklendi"] = false;
        $GLOBALS["comboTreeOlustur"] = false;

        $site->uyeYetkiYukle();
        if (issetValue($GLOBALS, "UyeKontrolEtme") !== true || _get("giris") == 1) {
            $site->uyeGirisKontrol();
        }
        if ($sayfayiYukle) {
            $site->sayfayiYukle();
        }
    }

    function sistemYukleOrtak($adminer = false, $sayfayiYukle = false) {

        global $isAjax;
        $isAjax = false; // Varsayılan olarak false
        // 1. Klasik AJAX Kontrolü (jQuery vb.)
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            $isAjax = true;
        }
        // 2. Fetch API ile gönderilen JSON istekleri için kontrol (Opsiyonel ama önerilir)
        elseif (!empty($_SERVER['CONTENT_TYPE']) && strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false) {
            $isAjax = true;
        }
        // 3. URL'den manuel ?ajax=1 kontrolü
        elseif (function_exists('_get') && _get("ajax")) {
            $isAjax = true;
        }
        // _get fonksiyonu yoksa standart $_GET kontrolü
        elseif (isset($_GET['ajax']) && $_GET['ajax']) {
            $isAjax = true;
        }

        global $smarty;
        if ($smarty) {
            return 1;
        }

        global $site;

        #session başlatmak gerekiyor
        if (session_status() == PHP_SESSION_NONE) {
            session_set_cookie_params([
                'lifetime' => 0,
                'path' => '/',
                'domain' => $_SERVER['HTTP_HOST'], // Veya '.siteadi.com'
                'secure' => true, // MUTLAKA SSL (HTTPS) OLMALI
                'httponly' => true,
                'samesite' => 'None'  // İŞTE SİHİRLİ KOD BU
            ]);
            session_start();
        }
     
        #L parametresi alınıp parcalanıp diziye aktarılıyor
        getAl();

        if (_get("version")) {
            CAl("VERSION", rand(1000, 9999), 1);
        }

        #-
        #-
        #site ön yüz dili yükleniyor
        global $dil;
        global $aktifDilAyarlar;

        $cd = str_replace(".", "_", CVer("SITE_URL")) . "_dil";
        $dil = CVer("SITE_DEFAULT_DIL");
        if (!isset($_SESSION["dil"])) {
            $_SESSION["dil"] = CVer("SITE_DEFAULT_DIL");
        }
        if (_get("dil") && isDil(_get("dil"))) {
            $_SESSION["dil"] = "_" . _get("dil");
        } else {
            if (isset($_COOKIE[$cd]) && isDil($_COOKIE[$cd])) {
                $_SESSION["dil"] = $_COOKIE[$cd];
            } elseif (isset($_SESSION["dil"]) && isDil($_SESSION["dil"])) {
                $_SESSION["dil"] = $_SESSION["dil"];
            } else {
                $_SESSION["dil"] = $dil;
            }
        }
        setcookie($cd, $_SESSION["dil"], ['samesite' => 'None', 'secure' => true, "expires" => time() + 3600]);
        $dil = SVer("dil");
        $this->yazilariYukle($dil);

        $dillerTablosu = siteDilleriVer();
        $aktifDilAyarlar = $dillerTablosu[$dil];
        #-
        #-
        #site parabirimi yükleniyor
        global $parabirimi;
        global $parabirimleri;
        $cd = str_replace(".", "_", CVer("SITE_URL")) . "_parabirimi";
        $parabirimi = CVer("SITE_DEFAULT_PARABIRIMI");
        if (!isset($_SESSION["parabirimi"])) {
            $_SESSION["parabirimi"] = CVer("SITE_DEFAULTPARA_BIRIMI");
        }
        if (_get("parabirimi") && isParaBirimi(_get("parabirimi"))) {
            $_SESSION["parabirimi"] = _get("parabirimi");
        } else {
            if (isset($_COOKIE[$cd]) && isParaBirimi($_COOKIE[$cd])) {
                $_SESSION["parabirimi"] = $_COOKIE[$cd];
            } elseif (isset($_SESSION["parabirimi"]) && isParaBirimi($_SESSION["parabirimi"])) {
                $_SESSION["parabirimi"] = $_SESSION["parabirimi"];
            } else {
                $_SESSION["parabirimi"] = $parabirimi;
            }
        }
        if (!(_get("parabirimi") && isParaBirimi(_get("parabirimi")))) {
            if (_get("dil") && isDil(_get("dil")) && $aktifDilAyarlar) {
                if (issetValue($aktifDilAyarlar, "parabirimi")) {
                    $_SESSION["parabirimi"] = $aktifDilAyarlar["parabirimi"];
                }
            }
        }
        setcookie($cd, $_SESSION["parabirimi"], ['samesite' => 'None', 'secure' => true, "expires" => time() + 3600]);
        $parabirimi = SVer("parabirimi");
        paraBirimleriVer();
        #-
        #-
        #smarty şablonu yükleniyor

        global $sablon;
        if (is_dir($this->rootPath . "siteler" . CVer("KLASOR") . "/" . CVer("SITE_SABLON"))) {
            $sablon = $this->rootPath . "siteler" . CVer("KLASOR") . "/" . CVer("SITE_SABLON");
        } else {
            $sablon = "sablonlar/" . CVer("SITE_SABLON");
        }
        if ($adminer) {
            $sablon = "adminer/tpl_admin_modern";
        }
        $smarty = new smartyau();
        $smarty->debugging = false;
        $smarty->setTemplateDir($this->rootPath . $sablon);
        $smarty->setCompileDir($this->rootPath . 'smarty_pages_c');
        if (!$adminer && $sayfayiYukle) {
            if (!file_exists("sablonlar/" . CVer("SITE_SABLON") . "/tmpconfig.php")) {
                die("Site şablon ayarları güncellenmesi gerekiyor. En kısa sürede güncellenecektir. Lütfen kısa süre sonra tekrar ziyaret edin.");
            }
            $this->yukle("sablonlar/" . CVer("SITE_SABLON") . "/tmpconfig.php");
        }

        #-
        #-
        #içerik sayfası yüklenecek
        global $p;
        global $d;
        global $pd;
        global $spd;

        if ($adminer) {
            $p = "/adminer/tpl_admin_modern";
            $smarty->assign("site", $site);
        } else {
            $p = "/" . "sablonlar/" . CVer("SITE_SABLON");
        }

        $pd = "/" . "sablonlar/_default";
        $d = CVer("URL_ALT_KLASOR") . "/siteler" . CVer("KLASOR");
        $spd = "_default";

        $smarty->assign("dilayar", $aktifDilAyarlar);
        $smarty->assign("dil", $dil);
        $smarty->assign("diller", $GLOBALS["diller"]);

        $smarty->assign("parabirimleri", $parabirimleri);
        $smarty->assign("parabirimi", $parabirimi);

        $smarty->assign("siteurl", CVer("SITE_URL"));
        $smarty->assign("version", CVer("VERSION"));
        $smarty->assign("aktifSayfa", _get("aktifsayfa"));
        $smarty->assign("ak", CVer("URL_ALT_KLASOR"));
        $smarty->assign("p", $p);
        $smarty->assign("pd", $pd);
        $smarty->assign("spd", $spd);
        $smarty->assign("d", "/siteler" . CVer("KLASOR"));

        #-
        #-
        #İçerik Fonksiyonları Başlıyor
        $this->yukle("classes/base/functions/icerikfonksiyonlari.php");
        if (!ks()) {
            ini_set("file_uploads", 0);
        }
        if (_get("enc")) {
            echo encrypt(_get("enc"));
        }
        if (_get("dec")) {
            echo _get("dec") . ": " . decrypt(_get("dec"));
        }
    }

    function sistemYukleSite($sayfayiYukle = true) {

        global $site;

        $this->_sistemYukleSite();

        $this->yukle("classes/base/site.php");
        $site = new site();

        $this->sistemYukleOrtak(false, $sayfayiYukle);

        if ($sayfayiYukle) {
            $this->siteHackKontrol();
            $this->siteBaskaSitePostEngelle();
            $this->siteHttpsYonlendir();
        }

        if ($sayfayiYukle) {
            #-
            #-
            #Siteye Özel Fonksiyonlar
            $site->__sayfayiYukle();
        }
    }

    function siteBaskaSitePostEngelle() {
        global $isAjax, $urlSiteAd;
        if (isset($_GET["L"])) {
            if (str_containsau($_GET["L"], "sepetodeme")) {
                return true;
            }
            if (str_containsau($_GET["L"], "sepet3dsonuc")) {
                return true;
            }
            if (isset($_GET["act"]) && str_containsau($_GET["act"], "sipariskaydet")) {
                return true;
            }
        }
        if ($isAjax || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            return true;
        }

        $referer = $_SERVER['HTTP_REFERER'] ?? '';
        $ssid = _post("ssid", "coz") ?: _get("ssid");

        // Referer kontrolü: farklı bir siteden gelen post
        if ($referer && !str_containsau($referer, $urlSiteAd)) {
            if (!$ssid || $ssid != SVer("ssid")) {
                header('Location: ' . url(""));
                exit;
            }
        }

        // Referer geçerli ama yine de güvenlik kontrolü
        if (!$ssid || $ssid != SVer("ssid") || !session_id()) {
            header('Location: ' . url(""));
            exit;
        }
    }

    function ziyaretcilereYaz() {
        global $isAjax;

        // --- 1. BOT KONTROLÜ (YENİ EKLENEN KISIM) ---
        // User Agent'ı alıp küçük harfe çevirelim
        $ua = isset($_SERVER['HTTP_USER_AGENT']) ? strtolower($_SERVER['HTTP_USER_AGENT']) : '';

        // Eğer User Agent BOŞ ise veya içinde bot kelimeleri geçiyorsa işlem yapma
        // Bu liste en yaygın botları kapsar.
        if (empty($ua) || preg_match('/(googlebot|bingbot|yandex|slurp|baiduspider|facebookexternalhit|twitterbot|telegrambot|discordbot|curl|wget|python|libwww|spider|crawler)/i', $ua)) {
            return; // Burası çalışırsa alt satırlara inmez, sayacı arttırmaz.
        }
        if ($isAjax) {
            return;
        }
        // ---------------------------------------------

        if (!isset($_SESSION["ziyaretcisayisitekil"])) {
            $row = myF(myQ("SELECT * FROM .idi.ziyaretciler WHERE tarih='" . date("Y-m-d") . "' LIMIT 1", 21));

            if ($row) {
                myGuncelle(".idi.ziyaretciler", "tarih", "'" . date("Y-m-d") . "'",
                        [
                            "ziyaretcisayisitekil" => ["ziyaretcisayisitekil+1", "alan"]
                            , "ziyaretcisayisicogul" => ["ziyaretcisayisicogul+1", "alan"]
                            , "bot" => [json_encode($_GET), "s"]
                        ], 21);
            } else {
                myEkle(".idi.ziyaretciler", [
                    "ziyaretcisayisitekil" => ["1", "i"]
                    , "ziyaretcisayisicogul" => ["1", "i"]
                    , "bot" => [json_encode($_GET), "s"]
                    , "tarih" => [date("Y-m-d"), "dt"]
                        ], 21);
            }
            $_SESSION["ziyaretcisayisitekil"] = 1;
        } else {
            // Oturumu varsa (daha önce girmişse) sadece çoğul sayıyı arttır
            $row = myF(myQ("SELECT * FROM .idi.ziyaretciler WHERE tarih='" . date("Y-m-d") . "' LIMIT 1", 21));

            if ($row) {
                myGuncelle(".idi.ziyaretciler", "tarih", "'" . date("Y-m-d") . "'",
                        [
                            "ziyaretcisayisicogul" => ["ziyaretcisayisicogul+1", "alan"]
                            , "bot" => [json_encode($_GET), "s"]
                        ], 21);
            } else {
                // Burası teorik olarak çok nadir çalışır (session var ama DB kaydı silinmişse)
                myEkle(".idi.ziyaretciler",
                        [
                            "ziyaretcisayisitekil" => ["1", "i"]
                            , "ziyaretcisayisicogul" => ["1", "i"]
                            , "bot" => [json_encode($_GET), "s"]
                            , "tarih" => [date("Y-m-d"), "dt"]
                        ], 21);
            }
        }
    }

    function siteHackKontrol() {
        #hack kontrol
        global $isAjax;
        if (!$isAjax) {
            #TODO:UNUTMA SÜREYİ DÜZELT
            $kontrolSuresi = 15 * 2; //1 dk
            $max_kez = 29;
            if (!isset($_SESSION['kezgirildi'])) {
                $_SESSION['kezgirildi'] = 0;
            }
            if (!isset($_SESSION['sonkontrolzamani']))
                $_SESSION['sonkontrolzamani'] = time();

            if ((time() - $_SESSION['sonkontrolzamani']) < $kontrolSuresi) {
                $_SESSION['kezgirildi']++;
            } else {
                $_SESSION['sonkontrolzamani'] = time();
                $_SESSION['kezgirildi'] = 0;
            }

            if ($_SESSION['kezgirildi'] > $max_kez || session_id() == "") {
                die(dc("Uyarı : Sizden aşırı istek geldi. Lütfen _sn saniye sonra tekrar deneyiniz.", "Uyarı : Sizden aşırı istek geldi. Lütfen _sn saniye sonra tekrar deneyiniz.", ["_sn" => $kontrolSuresi]));
            }
        }
    }

    function siteHttpsYonlendir() {
        $toProtokol = null;
        $towww = null;
        $iswww = false;
        $isprotokol = false;

        $protocol = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off') || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
        if (str_containsau(CVER("SITE_URL"), "https://") && $protocol == "http://") {
            $toProtokol = "https://";
            $isprotokol = true;
        }
        $www = str_containsau($_SERVER['HTTP_HOST'], "www") ? "www" : "";
        if (str_containsau(CVER("SITE_URL"), "//www.") && $www == "") {
            $iswww = true;
            $towww = "www." . $_SERVER['HTTP_HOST'];
        }
        if (!str_containsau(CVER("SITE_URL"), "//www.") && $www == "www") {
            $iswww = true;
            $towww = $_SERVER['HTTP_HOST'];
        }
        if (str_containsau(CVER("SITE_URL"), "//www.") && $www == "www") {
            $towww = $_SERVER['HTTP_HOST'];
        }

        if ($iswww || $isprotokol) {
            header('HTTP/1.1 301 Moved Permanently');
            $pr = $toProtokol ?? $protocol;
            $towww = CVER("HOST") ? CVER("HOST") : $towww;
            header('Location: ' . $pr . $towww . $_SERVER['REQUEST_URI']);
            exit;
        }
    }

    function yazilariYukle($dil) {
        global $dilCumleler;
        $dbKelimeler = myQ("SELECT idyazi, yazikey, yazi{$dil} FROM .idi.yazilar");
        if ($dbKelimeler) {
            while ($kelime = myF($dbKelimeler)) {
                $dilCumleler[$kelime["yazikey"]] = $kelime["yazi" . $dil];
            }
        }
    }

    function yukle($dosya) {
        $rootpath = $this->rootPathVer();
        $yolvedosyam = $rootpath . $dosya;
        include_once $yolvedosyam;
    }

    function rootPathVer($cache = true): string {
        if ($this->rootPath && $cache)
            return $this->rootPath;

        $this->rootPath = str_replace('\\', '/', __DIR__);
        $rootPathEx = explode("/", $this->rootPath);
        $ilkClassesi = array_search("classes", $rootPathEx);
        $rootPathSlice = array_slice($rootPathEx, 0, $ilkClassesi);
        $rootPathJoin = join("/", $rootPathSlice);
        $this->rootPath = $rootPathJoin . "/";

        global $rootPath;
        $rootPath = $this->rootPath;

        return $this->rootPath;
    }

    function confYukle() {
        if (session_id() == "") {
            date_default_timezone_set("Europe/Istanbul");
            ini_set("session.gc_maxlifetime", 60 * 60);
        }

        global $CONF;

        $dbAyarlar = myQ("SELECT * FROM .idi.ayarlar");

        if ($dbAyarlar) {
            while ($ayarlar = myF($dbAyarlar)) {
                if ($ayarlar["degeri"] == "true") {
                    CAl($ayarlar["anahtar"], true);
                } elseif ($ayarlar["degeri"] == "false") {
                    CAl($ayarlar["anahtar"], false);
                } else {
                    CAl($ayarlar["anahtar"], $ayarlar["degeri"]);
                }
            }
        }

        if (session_id() == "") {
            #TODO:sitenin ülkesine göre değiştireceksin.
            date_default_timezone_set(CVer("SYSTEM_TIME_ZONE", "Europe/Istanbul"));
            ini_set("session.gc_maxlifetime", CVer("SYSTEM_SESSION_TIME_OUT", 60 * 60));
        }
    }
}
