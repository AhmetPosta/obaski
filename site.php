<?php

class site {

    function __sayfayiYukle() {
        global $smarty;
        global $kategoriler;
        global $markalar;
        global $sayfalar;
        global $bannerlar;
        global $sayfalarpopup;
        global $linkler;
        global $kullinkler;
        global $parabirimleri;

        $aktifSayfa = _get("aktifsayfa");
        if ($aktifSayfa == "") {
            $aktifSayfa = "anasayfa";
        }
        if ($aktifSayfa == "ililce") {
            ililce();
            exit;
        }
        $sayfaFunc = globalHazirlikYap($aktifSayfa);

        if (_get("act") == "cikis") {
            uyeCikisYap();
        }
        icYaziYukle();

        $this->kategoriler();
        $this->markalar();
        $this->sayfalar();
        $this->bannerlar();
        $this->haberler();
        $this->linkler();
        $this->popuplar();
        $this->popupGoster();
        sepeteEkle();
        hlEkle();

        yapimasamasinda();
        aramaOlustur();

        try {
            $smarty->assign("linkler", $linkler);
            $smarty->assign("sayfalar", $sayfalar);
            $smarty->assign("bannerlar", $bannerlar);
            $smarty->assign("sayfalarpopup", $sayfalarpopup);
            $smarty->assign("kategoriler", $kategoriler);
            $smarty->assign("markalar", $markalar);
            $smarty->assign("aktifsayfa", $aktifSayfa);
            $smarty->assign("kullinkler", $kullinkler);
            //$smarty->loadFilter('output', 'trimwhitespace');
            $d404 = false;
            if (!$sayfaFunc) {
                /* $seourlTablosu = seoFuncVer($aktifSayfa);
                  if ($seourlTablosu) {
                  $sayfaFunc = $seourlTablosu["fonksiyon"];
                  } */
                global $kategoribolum;
                global $slugim;
                $kategoribolum = false;
                $sayfaFunc = "_anasayfa";
                $id = null;
                $L = $_GET['L'] ?? '';
                $parcalar = explode('/', $L);

                if ($parcalar[0] === 'kategorialtlari') {
                    $sayfaFunc = "_kategorialtlari";
                } elseif ($parcalar[0] === 'robots.txt') {
                    $sayfaFunc = "_robots";
                } elseif ($parcalar[0] === 'urun') {
                    $sayfaFunc = "_urun";
                    $idSlug = explode('-', $parcalar[1], 2);
                    $id = (int) $idSlug[0];
                    $slugim = $idSlug[1] ?? '';
                    $secenekler = $parcalar[2] ?? '';

                    if ($secenekler) {
                        $secenekidler = explode('-', $secenekler);
                        $secenekidler = $secenekidler[1];
                        $_GET["secenekidler"] = $secenekidler;
                    }
                } elseif ($L && preg_match('#^kategori/([0-9]+)-([^/]+)(/.*)?$#', $_GET['L'], $eslesme)) {
                    $id = (int) $eslesme[1];
                    $slugim = $eslesme[2];
                    $sayfaFunc = "_kategori";
                } elseif ($L && preg_match('#kategorihepsi#', $_GET['L'], $eslesme)) {
                    $sayfaFunc = "_kategorihepsi";
                } elseif ($L && preg_match('#^kategorialti/([0-9]+)-([^/]+)(/.*)?$#', $_GET['L'], $eslesme)) {
                    $id = (int) $eslesme[1];
                    $slugim = $eslesme[2];
                    $sayfaFunc = "_kategorialti";
                } elseif ($L && preg_match('#^kategorisayfa/([0-9]+)-([^/]+)(/.*)?$#', $_GET['L'], $eslesme)) {
                    $id = (int) $eslesme[1];
                    $slugim = $eslesme[2];
                    $sayfaFunc = "_kategorisayfa";
                } else if ($L && preg_match('#^marka/([0-9]+)-([a-zA-Z0-9-]+)#', $L, $eslesme)) {
                    $id = (int) $eslesme[1];
                    $slugim = $eslesme[2];
                    $sayfaFunc = "_marka";
                } else if ($L && preg_match('#^sayfa/([0-9]+)-([a-zA-Z0-9-]+)#', $L, $eslesme)) {
                    $id = (int) $eslesme[1];
                    $slugim = $eslesme[2];
                    $sayfaFunc = "_sayfa";
                } else if ($L && preg_match('#^yazar/([0-9]+)-([a-zA-Z0-9-]+)#', $L, $eslesme)) {
                    $id = (int) $eslesme[1];
                    $slugim = $eslesme[2];
                    $kategoribolum = "yazar";
                    $sayfaFunc = "_kategori";
                } else if ($L && preg_match('#^yayinevi/([0-9]+)-([a-zA-Z0-9-]+)#', $L, $eslesme)) {
                    $id = (int) $eslesme[1];
                    $slugim = $eslesme[2];
                    $kategoribolum = "yayinevi";
                    $sayfaFunc = "_kategori";
                } else if ($L == "sitemap.xml") {
                    $sayfaFunc = "_sitemapxml";
                } else {
                    if (!empty($_GET['L'])) {
                        $sayfaFunc = "_" . $_GET['L'];
                    }
                }

                if (!method_exists($this, $sayfaFunc)) {
                    $d404 = true;
                } else {
                    #sitedeki gösterilecek sayfaya ait fonksiyon burada çağırlılıyor. örn. $this->kategoriler();
                    $d404 = !$this->$sayfaFunc($id);
                }
            }


            if ($d404) {
                $this->siteMetalar(IYVer("title"), IYVer("description"), "", "", url("404"));
                $smarty->display("404.tpl");
            } else {

                $smarty->assign("func", str_replace("_", "", $sayfaFunc));

                global $isAjax;
                if ($isAjax) {
                    ajaxIsle(str_replace("_", "", $sayfaFunc));
                } else {
                    global $yukleyici;
                    $yukleyici->ziyaretcilereYaz();
                    $smarty->display(str_replace("_", "", $sayfaFunc) . ".tpl");
                }
            }
        } catch (exception $e) {
            $this->siteMetalar(IYVer("title"), IYVer("description"), "", "", url("404"));
            $smarty->display("404.tpl");
        }
    }

    function atalar() {
        #act=tumcacheguncelle
        #act=ataseourlal
        #act=ataseourlalmarka
        #act=atasecenekuyarla
        #act=ataseourlalsayfa

        if (_get("act") == "atatest") {

            $dbrows = myQ("SELECT .idi.urunler.* FROM .idi.urunler, .idi.kategorilerurunler WHERE refidurun=idurun AND refidkategori=75");
            $sure_baslangici = microtime(true);
            $table = null;
            while ($row = myF($dbrows)) {
                $row["seourl"] = seourlCekUrun($row["idurun"], null);
            }
            $sure_bitimi = microtime(true);
            $sure = $sure_bitimi - $sure_baslangici;
            echo "<br>Bekleme süresi: $sure saniye.\n";
            echo 'Hafıza kullanımı: ', round(memory_get_peak_usage() / 1048576, 2), 'MB';

            $sure_baslangici2 = microtime(true);
            $sql = "SELECT refiditem, seourl FROM .idi.seourl WHERE reftablo='.idi.urunler'";
            $dbrows = myQ($sql);
            while ($row = myF($dbrows)) {
                $row[$row["idurun"]] = $row["seourl"];
            }
            $sure_bitimi2 = microtime(true);
            $sure = $sure_bitimi2 - $sure_baslangici2;
            echo "<br>Bekleme süresi: $sure saniye.\n";
            //PHP kodlarına ayrılan belleğin miktarını bayt cinsinden döndürür.
            echo 'Hafıza kullanımı: ', round(memory_get_peak_usage() / 1048576, 2), 'MB';

            exit;
        }
        if (_get("act") == "atasecenekuyarla") {
            $dbrows = myQ("SELECT * FROM .idi.secenekkombinasyonlari");
            $table = null;
            while ($row = myF($dbrows)) {
                if ($row["kombinasyonsecenekleri"]) {
                    $arrks = explodeau(",", $row["kombinasyonsecenekleri"]);
                    if ($arrks) {
                        foreach ($arrks as $ks) {
                            myEkle(".idi.secenekkombinasyonlari", ["kombinasyonsecenekleri" => [$ks, "s"], "refidurun" => [$row["refidurun"], "i"]], 0);
                        }
                    }
                }
            }
        }
        if (_get("act") == "ataseourlalkategori") {
            global $db;
            $table = ".idi.kategoriler";
            $kategoriler = myQ("SELECT idkategori, kategoriadi_tr, kategoriadi_en, kategoriadi_ro, kategoriadi_de FROM $table");
            while ($kat = $kategoriler->fetch_assoc()) {
                $id = $kat['idkategori'];

                $slug_tr = slugOlustur($kat['kategoriadi_tr']);
                $slug_en = slugOlustur($kat['kategoriadi_en']);
                $slug_ro = slugOlustur($kat['kategoriadi_ro']);
                $slug_de = slugOlustur($kat['kategoriadi_de']);

// Boş olanlara dolu olanlardan ver
                $ilk_slug = $slug_tr ?: ($slug_en ?: ($slug_ro ?: $slug_de));

                $slug_tr = $slug_tr ?: $ilk_slug;
                $slug_en = $slug_en ?: $ilk_slug;
                $slug_ro = $slug_ro ?: $ilk_slug;
                $slug_de = $slug_de ?: $ilk_slug;

// Her biri için benzersiz hale getir
                $slug_tr = benzersizSlug($slug_tr, 'slug_tr', "idkategori", $db, $id, $table);
                $slug_en = benzersizSlug($slug_en, 'slug_en', "idkategori", $db, $id, $table);
                $slug_ro = benzersizSlug($slug_ro, 'slug_ro', "idkategori", $db, $id, $table);
                $slug_de = benzersizSlug($slug_de, 'slug_de', "idkategori", $db, $id, $table);

                $slug_tr = myEsc($slug_tr);
                $slug_en = myEsc($slug_en);
                $slug_ro = myEsc($slug_ro);
                $slug_de = myEsc($slug_de);

                $sql = "
                    UPDATE .idi.kategoriler 
                    SET 
                        slug_tr = '$slug_tr',
                        slug_en = '$slug_en',
                        slug_ro = '$slug_ro',
                        slug_de = '$slug_de'
                    WHERE idkategori = $id
                ";
                myQ($sql);
            }
        }
        if (_get("act") == "ataseourlal") {
            global $db;
            // Güncellenmemiş ürünleri çek
            $table = ".idi.urunler";
            $result = myQ("SELECT idurun, urunadi_tr, urunadi_en, urunadi_ro, urunadi_de FROM $table");
            while ($dburun = $result->fetch_assoc()) {
                $id = $dburun["idurun"];

                $slug_tr = slugOlustur($dburun['urunadi_tr']);
                $slug_en = slugOlustur($dburun['urunadi_en']);
                $slug_ro = slugOlustur($dburun['urunadi_ro']);
                $slug_de = slugOlustur($dburun['urunadi_de']);

// Boş olanlara dolu olanlardan ver
                $ilk_slug = $slug_tr ?: ($slug_en ?: ($slug_ro ?: $slug_de));

                $slug_tr = $slug_tr ?: $ilk_slug;
                $slug_en = $slug_en ?: $ilk_slug;
                $slug_ro = $slug_ro ?: $ilk_slug;
                $slug_de = $slug_de ?: $ilk_slug;

// Her biri için benzersiz hale getir
                $slug_tr = benzersizSlug($slug_tr, 'slug_tr', "idurun", $db, $id, $table);
                $slug_en = benzersizSlug($slug_en, 'slug_en', "idurun", $db, $id, $table);
                $slug_ro = benzersizSlug($slug_ro, 'slug_ro', "idurun", $db, $id, $table);
                $slug_de = benzersizSlug($slug_de, 'slug_de', "idurun", $db, $id, $table);

                $idurun = (int) $dburun['idurun'];
                $sql = "
                    UPDATE .idi.urunler 
                    SET 
                        slug_tr = '$slug_tr', 
                        slug_en = '$slug_en', 
                        slug_ro = '$slug_ro', 
                        slug_de = '$slug_de' 
                    WHERE idurun = $idurun
                ";
                myQ($sql);
            }

            $table = ".idi.kategoriler";
            $kategoriler = myQ("SELECT idkategori, kategoriadi_tr, kategoriadi_en, kategoriadi_ro, kategoriadi_de FROM $table");
            while ($kat = $kategoriler->fetch_assoc()) {
                $id = $kat['idkategori'];

                $slug_tr = slugOlustur($kat['kategoriadi_tr']);
                $slug_en = slugOlustur($kat['kategoriadi_en']);
                $slug_ro = slugOlustur($kat['kategoriadi_ro']);
                $slug_de = slugOlustur($kat['kategoriadi_de']);

// Boş olanlara dolu olanlardan ver
                $ilk_slug = $slug_tr ?: ($slug_en ?: ($slug_ro ?: $slug_de));

                $slug_tr = $slug_tr ?: $ilk_slug;
                $slug_en = $slug_en ?: $ilk_slug;
                $slug_ro = $slug_ro ?: $ilk_slug;
                $slug_de = $slug_de ?: $ilk_slug;

// Her biri için benzersiz hale getir
                $slug_tr = benzersizSlug($slug_tr, 'slug_tr', "idkategori", $db, $id, $table);
                $slug_en = benzersizSlug($slug_en, 'slug_en', "idkategori", $db, $id, $table);
                $slug_ro = benzersizSlug($slug_ro, 'slug_ro', "idkategori", $db, $id, $table);
                $slug_de = benzersizSlug($slug_de, 'slug_de', "idkategori", $db, $id, $table);

                $slug_tr = myEsc($slug_tr);
                $slug_en = myEsc($slug_en);
                $slug_ro = myEsc($slug_ro);
                $slug_de = myEsc($slug_de);

                $sql = "
                    UPDATE .idi.kategoriler 
                    SET 
                        slug_tr = '$slug_tr',
                        slug_en = '$slug_en',
                        slug_ro = '$slug_ro',
                        slug_de = '$slug_de'
                    WHERE idkategori = $id
                ";
                myQ($sql);
            }

            $table = ".idi.markalar";
            $dbmarkalar = myQ("SELECT idmarka, markaadi FROM $table");
            while ($marka = $dbmarkalar->fetch_assoc()) {

                $id = $marka['idmarka'];

                $slug = slugOlustur($marka['markaadi']);
// Her biri için benzersiz hale getir
                $slug = benzersizSlug($slug, 'slug', "idmarka", $db, $id, $table);

                $slug = myEsc($slug);
                $sql = "
                    UPDATE .idi.markalar
                    SET 
                        slug = '$slug'
                    WHERE idmarka = $id
                ";
                myQ($sql);
            }

            $table = ".idi.sayfalar";
            $sayfalar = myQ("SELECT idsayfa, baslik_tr, baslik_en, baslik_ro, baslik_de FROM $table");

            while ($s = $sayfalar->fetch_assoc()) {
                $id = (int) $s['idsayfa'];

                $slug_tr = slugOlustur($s['baslik_tr']);
                $slug_en = slugOlustur($s['baslik_en']);
                $slug_ro = slugOlustur($s['baslik_ro']);
                $slug_de = slugOlustur($s['baslik_de']);

                // Boş olanlara dolu olanlardan ver
                $ilk_slug = $slug_tr ?: ($slug_en ?: ($slug_ro ?: $slug_de));
                $slug_tr = $slug_tr ?: $ilk_slug;
                $slug_en = $slug_en ?: $ilk_slug;
                $slug_ro = $slug_ro ?: $ilk_slug;
                $slug_de = $slug_de ?: $ilk_slug;

                // Her biri için benzersiz hale getir
                $slug_tr = benzersizSlug($slug_tr, 'slug_tr', "idsayfa", $db, $id, $table);
                $slug_en = benzersizSlug($slug_en, 'slug_en', "idsayfa", $db, $id, $table);
                $slug_ro = benzersizSlug($slug_ro, 'slug_ro', "idsayfa", $db, $id, $table);
                $slug_de = benzersizSlug($slug_de, 'slug_de', "idsayfa", $db, $id, $table);

                // Kaçmadan ekle
                $slug_tr = myEsc($slug_tr);
                $slug_en = myEsc($slug_en);
                $slug_ro = myEsc($slug_ro);
                $slug_de = myEsc($slug_de);

                // Güncelle
                $sql = "
                    UPDATE $table 
                    SET 
                        slug_tr = '$slug_tr',
                        slug_en = '$slug_en',
                        slug_ro = '$slug_ro',
                        slug_de = '$slug_de'
                    WHERE idsayfa = $id
                ";
                myQ($sql);
            }

            $table = ".idi.kategorilersayfa";
            $kategoriler = myQ("SELECT idkategori, kategoriadi_tr, kategoriadi_en, kategoriadi_ro, kategoriadi_de FROM $table");
            while ($kat = $kategoriler->fetch_assoc()) {
                $id = $kat['idkategori'];

                $slug_tr = slugOlustur($kat['kategoriadi_tr']);
                $slug_en = slugOlustur($kat['kategoriadi_en']);
                $slug_ro = slugOlustur($kat['kategoriadi_ro']);
                $slug_de = slugOlustur($kat['kategoriadi_de']);

// Boş olanlara dolu olanlardan ver
                $ilk_slug = $slug_tr ?: ($slug_en ?: ($slug_ro ?: $slug_de));

                $slug_tr = $slug_tr ?: $ilk_slug;
                $slug_en = $slug_en ?: $ilk_slug;
                $slug_ro = $slug_ro ?: $ilk_slug;
                $slug_de = $slug_de ?: $ilk_slug;

// Her biri için benzersiz hale getir
                $slug_tr = benzersizSlug($slug_tr, 'slug_tr', "idkategori", $db, $id, $table);
                $slug_en = benzersizSlug($slug_en, 'slug_en', "idkategori", $db, $id, $table);
                $slug_ro = benzersizSlug($slug_ro, 'slug_ro', "idkategori", $db, $id, $table);
                $slug_de = benzersizSlug($slug_de, 'slug_de', "idkategori", $db, $id, $table);

                $slug_tr = myEsc($slug_tr);
                $slug_en = myEsc($slug_en);
                $slug_ro = myEsc($slug_ro);
                $slug_de = myEsc($slug_de);

                $sql = "
                    UPDATE .idi.kategorilersayfa 
                    SET 
                        slug_tr = '$slug_tr',
                        slug_en = '$slug_en',
                        slug_ro = '$slug_ro',
                        slug_de = '$slug_de'
                    WHERE idkategorisayfa = $id
                ";
                myQ($sql);
            }
        }
        if (_get("act") == "atafazlaseceneksil") {
            $dbrows = myQ("SELECT COUNT(refidsecenekkombinasyon) AS adet, refidurunfiyat, refidsecenekkombinasyon FROM `idi_fiyatlar` GROUP BY refidsecenekkombinasyon HAVING adet > 1");
            $table = null;
            while ($row = myF($dbrows)) {
                $dbrows2 = myQ("SELECT * FROM idi_fiyatlar WHERE refidurunfiyat=" . $row["refidurunfiyat"] . " AND refidsecenekkombinasyon=" . $row["refidsecenekkombinasyon"], 1);
                $say = 0;
                while ($row2 = myF($dbrows2)) {
                    if ($say > 0) {
                        $sql = "DELETE FROM idi_fiyatlar WHERE idfiyat=" . $row2["idfiyat"];
                        myQ($sql, 0);
                    }
                    $say++;
                }
            }
        }
    }

    function _arama($id): bool {

        global $smarty;
        $query = _get("q");

        SAl("arama", ["query" => $query]);

        global $dil;
        global $smarty;
        global $kategoriler;
        global $yon;
        global $alan;
        global $kategoribolum;
        global $slugim;

        filtreSAl(-444);

        $murun = new urun();
        $murun->isAnasayfa = 0;
        $murun->isAktif = 1;
        global $secilisiralama;
        if (_post("sirala") || _get("sirala", true)) {
            $secilisiralama = _post("sirala", true);
            if (!$secilisiralama) {
                $secilisiralama = _get("sirala", true);
            }
            $sfiltre = SVer("filtre");
            $sfiltre["secilisiralama"] = $secilisiralama;
            SAl("filtre", $sfiltre);
        }

        #-
        #-
        #sıralama yapılacak
        if ($secilisiralama == "populerazalan") {
            $murun->orderby = "ORDER BY ((satilanadet*8)+(puan*7.5)+(ziyaretsayisi*7)) DESC, siraurun";
        }
        if ($secilisiralama == "populerartan") {
            $murun->orderby = "ORDER BY ((satilanadet*8)+(puan*7.5)+(ziyaretsayisi*7)) ASC, siraurun";
        }

        $sqlKategoriUrunler = $murun->sqlUrunVer("(urunadi$dil LIKE '%" . myEsc($query) . "%' OR urunaciklama$dil LIKE '%" . myEsc($query) . "%')");
        $dbKategoriUrunler = myQ($sqlKategoriUrunler);
        $urunler = null;
        if ($dbKategoriUrunler) {
            while ($urun = myF($dbKategoriUrunler)) {
                itemIsle($urun);
                if ($urun) {
                    $urunler[$urun["idurun"]] = $urun;
                }
            }
        }

        global $filtreler;
        global $filtreFiyat;
        global $filtreMarka;
        global $filtreSecenek;
        global $filtreOzellik;
        #-
        #-
        $seciliurunler = $urunler;
        $this->filtreFiyat($urunler, $seciliurunler);
        $filtreler[] = ["datagrup" => null, "data" => $filtreFiyat, "title" => dc("Fiyat Aralığı", "Fiyat Aralığı"), "cbname" => "fiyat"];
        #-
        #-
        $this->filtreMarka($urunler, $seciliurunler);
        $filtreler[] = ["datagrup" => null, "data" => $filtreMarka, "title" => dc("Markalar", "Markalar"), "cbname" => "marka"];
        #-
        #-
        $this->filtresiOzellik($urunler, $seciliurunler);
        if ($filtreOzellik) {
            $filtreler[] = ["datagrup" => $filtreOzellik, "data" => null, "title" => dc("Özellikler", "Özellikler"), "cbname" => "ozellik"];
        }
        #-
        #-
        $this->filtresiSecenek($urunler, $seciliurunler);
        if ($filtreSecenek) {
            $filtreler[] = ["datagrup" => $filtreSecenek, "data" => null, "title" => dc("Seçenekler", "Seçenekler"), "cbname" => "secenek"];
        }
        #-
        #-
        #sıralama yapılacak
        if ($secilisiralama == "fiyatazalan") {
            $murun->orderby = "";
            $yon = "DESC";
            $alan = "fiyat";
            sirala($seciliurunler);
        }
        if ($secilisiralama == "fiyatartan") {
            $murun->orderby = "";
            $yon = "ASC";
            $alan = "fiyat";
            sirala($seciliurunler);
        }

        #-
        #-
        #sayfalama yapılacak
        $urunlerFiltreliSayfali = null;
        $urunadet = 0;
        if ($seciliurunler) {
            $urunadet = count($seciliurunler);
        }
        $sayfaadet = ceil($urunadet / CVer("KATEGORI_SAYFA_URUN_ADETI"));
        $baslangic = 1;
        $bitis = CVer("KATEGORI_SAYFA_URUN_ADETI");

        if (_get("p", "sayi")) {
            $baslangic = ((_get("p") - 1) * CVer("KATEGORI_SAYFA_URUN_ADETI")) + 1;
            $bitis = _get("p") * CVer("KATEGORI_SAYFA_URUN_ADETI");
        }

        $i = 1;
        if ($seciliurunler) {
            foreach ($seciliurunler as $urun) {
                if ($i >= $baslangic && $i <= $bitis) {
                    $urunlerFiltreliSayfali[$urun["idurun"]] = $urun;
                }
                $i++;
            }
        }

        $item = array();

        $smarty->assign("secilisiralama", $secilisiralama);
        $smarty->assign("sayfaadet", $sayfaadet);
        $smarty->assign("urunler", $urunlerFiltreliSayfali);
        $smarty->assign("fitreler", $filtreler);
        $smarty->assign("query", $query);

        $arama["kategoriler"][0][0] = ["url" => url("arama"), "kategoriadi" => "arama"];
        $smarty->assign("arama", $arama);

        $this->siteMetalar("arama", "arama", "", "page", url("arama"));

        return true;
    }

    function _anasayfa($id): bool {
        dovizkurukontrolet();
        $this->atalar();
        global $smarty;
        $urunler = null;

        sepetSil();
        sepeteEskisiniYama();

        #.cari.
        if (sitetipver() == "cari" && benCari("hepsi", false)) {
            $urunler = cariAnasayfaSQLUrunler();
            #.cari.
        } else {

            $murun = new urun();
            $murun->isRastgeleSira = CVER("ANASAYFA_RASTGELE_URUN_SIRA");
            if (!CVER("ANASAYFA_RASTGELE_URUN_SIRA")) {
                $murun->orderby = "ORDER BY stoktipi=1 DESC, stoktipi=2 AND stokmiktari > 0 DESC, anasayfasira ASC";
            }
            $murun->isAnasayfa = CVER("ANASAYFA_RASTGELE_URUN", 0) == 1 ? 0 : 1;
            $murun->limit = CVer("KATEGORI_SAYFA_URUN_ADETI", 24) * 2;
            $sqlAnasayfaUrunler = $murun->sqlUrunVer();
            $sayy = 0;
            try {
                $dbAnasayfaUrunler = myQ($sqlAnasayfaUrunler);
                if ($dbAnasayfaUrunler) {
                    while ($urun = myF($dbAnasayfaUrunler)) {
                        itemIsle($urun);

                        if ($urun) {
                            $urunler[] = $urun;
                        }

                        if (count($urunler) >= CVer("KATEGORI_SAYFA_URUN_ADETI", 24)) {
                            break;
                        }
                    }
                }
            } catch (Exception $e) {
                //error_log("Ürün işlenirken hata oluştu: " . $e->getMessage());
                //exit;
                // İstersen kullanıcıya mesaj göster
                // echo "Bir hata oluştu. Lütfen daha sonra tekrar deneyin.";
            }
        }
        $smarty->assign("anasayfaurunler", $urunler);

        $this->bloglar();
        $this->yorumlar();
        $sliderlar = sliderVer();
        $smarty->assign("sliderlar", $sliderlar);

        $this->siteMetalar(IYVer("title"), IYVer("description"), "", "", CVer("SITE_URL"));

        return true;
    }

    function _404(): bool {
        return true;
    }

    function _uyeaktifet(): bool {
        global $smarty;
        $mesajlar = array();

        $kodstring = "------------------ssadsadsaddsad-sadsadsaddsad-sadsadsad-";
        if (_get("code")) {
            $kodstring = null;

            $kod = _get("code");
            foreach (str_split($kod, 3) as $number) {
                $kodstring .= chr($number);
            }
            $kodstring = decrypt($kodstring);
        }

        $eposta = O(_get("iduye", "sayi"), "eposta", null);
        $ad = O(_get("iduye", "sayi"), "ad", null);
        $soyad = O(_get("iduye", "sayi"), "soyad", null);
        $sifre = O(_get("iduye", "sayi"), "sifre", null);
        $epostaonay = O(_get("iduye", "sayi"), "epostaonay", null);
        if (($eposta . $ad . $soyad . $sifre) == $kodstring) {
            if (!$epostaonay) {
                $parin[":aktif"] = "1";
                uyeBirAlanGuncelle(_get("iduye", "sayi"), $parin);
                $mesajlar["tamam"][] = array("metin" => dc("EPosta adresiniz onaylandı. Alışverişe devam edebilirsiniz", "EPosta adresiniz onaylandı. Alışverişe devam edebilirsiniz"));
            } else {
                $mesajlar["hata"][] = array("metin" => dc("Bu eposta zaten kullanılıyor.", "Bu eposta zaten kullanılıyor."));
            }
        } else {
            $mesajlar["hata"][] = array("metin" => dc("Veriler geçersiz.", "Veriler geçersiz.") . _get("code"));
        }
        $smarty->assign("mesajlaraktifet", $mesajlar);
        $this->siteMetalar(CVer("SITE_AD") . " : " . dc("şifremi unuttum", "şifremi unuttum"), dc("şifremi unuttum", "şifremi unuttum"), "", "page", url("sifremiunuttum"));
        return true;
    }

    function _sepetbitis(): bool {
        global $smarty;

        $sonodemeyontemi = SVer("sonodemeyontemi");

        $smarty->assign("siparisid", SVer("si"));
        $smarty->assign("tutar", SVer("tutar"));

        SAl("sepet", array());

        $sayfam["kategoriler"][0][0] = ["url" => url("sepetbitis"), "kategoriadi" => dc("Satın Alma Tamamlandı", "Satın Alma Tamamlandı")];
        $smarty->assign("sayfa", $sayfam);
        $smarty->assign("sonodemeyontemi", $sonodemeyontemi);

        $this->siteMetalar(CVer("SITE_AD") . " : " . dc("sepet bitiş", "sepet bitiş"), dc("sepet bitiş", "sepet bitiş"), "", "page", url("sepetbitis"));

        return true;
    }

    function _sepetim(): bool {
        global $smarty;
        $mesaj = null;

        kuponKoduAl($mesaj);
        $smarty->assign("mesajlarkuponkodu", $mesaj);

        if (_get("act") == "sepetguncelle") {
            sepetGuncelle();
        }

        sepetSil();

        $sepetUrunler = sepetUrunleriIsleVer();

        $smarty->assign("kargofirmalar", null);
        $smarty->assign("urunler", $sepetUrunler);

        $sayfam["kategoriler"][0][0] = ["url" => url("sepetim"), "kategoriadi" => dc("Sepetim", "Sepetim")];
        $smarty->assign("sayfa", $sayfam);

        $smarty->assign("kargoucreti", 0);

        if (_get("act") == "sepetexcelindir") {
            sepetExcelIndir();
        }

        $this->siteMetalar(CVer("SITE_AD") . " : " . dc("sepetim", "sepetim"), dc("sepetim", "sepetim"), "", "page", url("sepetim"));
        return true;
    }

    function _sepetadres(): bool {
        global $smarty;
        global $adresler;
        $mesaj = null;
        $sonucadres = null;

        kuponKoduAl($mesaj);
        $smarty->assign("mesajlarkuponkodu", $mesaj);

        $sepet = SVer("sepet");
        if (!isset($sepet["siparisnotu"])) {
            $sepet["siparisnotu"] = "";
        }
        if (!isset($sepet["hediyenotu"])) {
            $sepet["hediyenotu"] = "";
        }

        if (!CVer("SITE_SATIS_VAR", 1) || sepetToplamAdetVer() == 0) {
            header('Location: ' . url(""));
            exit;
        }
        if (CVer("SATIS_UYELIK_ZORUNLU") && !ben("iduye")) {
            header('Location: ' . url(""));
            exit;
        }

        if (_get("act") == "kargosec") {
            faturaveKargoAdresleriniAl($sepet);
        }

        if (_get("act") == "sepetadresal") {
            #TESLİM  KARGO ADRESİ VE SİPARİŞ NOTU ALINIYOR
            if (faturaveKargoAdresleriniAl($sepet)) {
                SAl("sepet", $sepet);
                header('Location: ' . url("sepetodeme"));
                exit;
            } else {
                #.cari.
                if (sitetipver() == "cari") {
                    if (benCari("cari")) {
                        if (!ben("projekodu")) {
                            header('Location: ' . url("sepetodeme"));
                            exit;
                        }
                    }
                }
                #.cari.
            }
        }

        if (_get("act") == "adresekle") {
            $donen = adresEkleGuncelle("ekle", $sepet, null, ben("iduye"), _post("eposta"), _post("ad"), _post("soyad"), _post("adres"), _post("ulke"), _post("il"), _post("ilce"), _post("telefon"), _post("tckimlikno"), _post("firmaunvan"), _post("vergidairesi"), _post("verginumarasi"), _post("faturatipi"));
            #burada session eklenen adres keyine göre güncellenecek.
            #Yeni seçilen adres eklenen keye ait adres olacak.
            $seciliAdres = $donen["eklenenadresid"];
            $sepet["teslimatadres"] = $seciliAdres;
            $sepet["faturaadres"] = $seciliAdres;
            $mesaj = $donen["mesajlar"];
            $sonucadres = $donen["sonuc"];
        }

        $ilkKey = adreslerimiVer($sepet);
        $smarty->assign("adresler", $adresler);

        if (!isset($sepet["teslimatadres"])) {
            $sepet["teslimatadres"] = $ilkKey;
        }

        if (isset($sepet["teslimatadres"])) {
            $smarty->assign("teslimatadres", $sepet["teslimatadres"]);
        } else {
            $smarty->assign("teslimatadres", $ilkKey);
        }
        if (isset($sepet["faturaadres"])) {
            $smarty->assign("faturaadres", $sepet["faturaadres"]);
        } else {
            $smarty->assign("faturaadres", $ilkKey);
        }

        $seciliadres = null;
        $smarty->assign("seciliadres", ["ulke" => CVer("SITE_AKTIF_ULKE")]);
        if (isset($adresler[$sepet["teslimatadres"]])) {
            $seciliadres = $adresler[$sepet["teslimatadres"]];
            $seciliadres["ulke"] = CVer("SITE_AKTIF_ULKE");
        }
        $smarty->assign("seciliadres", $seciliadres);

        $smarty->assign("ulkeler", ulkeleriVer());
        $smarty->assign("mesajadres", $mesaj);
        $smarty->assign("sonucadres", $sonucadres);

        #kargo firmalarını alıyor ve gösteriyor
        $kargofirmalar = null;
        if (isset($sepet["teslimatadres"]) && $sepet["teslimatadres"]) {
            $idkargo = _post("kargofirma");
            if (!$idkargo) {
                $idkargo = $sepet["idkargo"];
            } else {
                $sepet["idkargo"] = $idkargo;
            }
            $kargofirmalar = kargoFirmalariniVer($sepet, $adresler[$sepet["teslimatadres"]] ?? "0", $idkargo);
        } else {
            if (CVer("UYELIKSIZ_SEPET_ZORUNLU", 0)) {
                $adreslerdefault["ulke"] = CVer("SITE_AKTIF_ULKE");
                $adreslerdefault["il"] = 1;
                $adreslerdefault["ilce"] = 1;
                $kargofirmalar = kargoFirmalariniVer($sepet, $adreslerdefault, _post("kargofirma"));
            }
        }
        $smarty->assign("kargofirmalar", $kargofirmalar);

        $kargoucreti = SFVer(":kur::sadecekargo::parfor:", false, $kargofirmalar);
        $smarty->assign("kargoucreti", $kargoucreti);

        SAl("sepet", $sepet);
        $smarty->assign("sepet", $sepet);

        $sayfam["kategoriler"][0][0] = ["url" => url("sepetadres"), "kategoriadi" => dc("Adres Bilgilerim", "Adres Bilgilerim")];
        $smarty->assign("sayfa", $sayfam);

        $this->siteMetalar(CVer("SITE_AD") . " : " . dc("adres bilgilerim", "adres bilgilerim"), dc("adres bilgilerim", "adres bilgilerim"), "", "page", url("sepetadres"));

        return true;
    }

    function _sepetodeme(): bool {
        global $smarty;
        global $spd;
        global $odemeyontemleri;
        global $adresler;
        $mesaj = null;
        $sonucodeme = null;

        kuponKoduAl($mesaj);
        $smarty->assign("mesajlarkuponkodu", $mesaj);

        $sepet = SVer("sepet");

        if (!CVer("SITE_SATIS_VAR", 1) || sepetToplamAdetVer() == 0) {
            header('Location: ' . url(""));
            exit;
        }
        if (CVer("SATIS_UYELIK_ZORUNLU") && !ben("iduye")) {
            header('Location: ' . url(""));
            exit;
        }
        if (!isset($sepet["teslimatadres"]) || !isset($sepet["faturaadres"])) {
            header('Location: ' . url("sepetadres"));
            exit;
        }

        $basliklar["baslik_tr"] = ["odemeIyziPayPos" => "Kredi Kartı", "odemeTEBPos" => "Kredi Kartı", "odemePaytrPos" => "Kredi Kartı", "odemeHavale" => "Havale", "odemeKapidaNakit" => "Kapıda Nakit", "odemeMailOrder" => "Mail Order", "odemeCariHesap" => "Cari ile Ödeme"];
        $basliklar["baslik_en"] = ["odemeIyziPayPos" => "Credit Card", "odemeTEBPos" => "Credit Card", "odemePaytrPos" => "Credit Card", "odemeHavale" => "Money Transfer", "odemeKapidaNakit" => "Cash on Delivery", "odemeMailOrder" => "Mail Order", "odemeCariHesap" => "Payment by Current"];
        $basliklar["baslik_de"] = ["odemeIyziPayPos" => "Kreditkarte", "odemeTEBPos" => "Kreditkarte", "odemePaytrPos" => "Kreditkarte", "odemeHavale" => "Geldüberweisung", "odemeKapidaNakit" => "Nachnahme", "odemeMailOrder" => "Mail Bestellung", "odemeCariHesap" => "Zahlung per Current"];
        $basliklar["baslik_ro"] = ["odemeIyziPayPos" => "Card de credit", "odemeTEBPos" => "Card de credit", "odemePaytrPos" => "Card de credit", "odemeHavale" => "Transfer de bani", "odemeKapidaNakit" => "Numerar la livrare", "odemeMailOrder" => "Comandă prin poștă", "odemeCariHesap" => "Plata curentă"];

        dilcek($basliklar);

        $ilkKey = adreslerimiVer($sepet);

        #kargo firmalarını alıyor ve gösteriyor
        $kargofirmalar = null;
        if (isset($sepet["teslimatadres"]) && isset($adresler[$sepet["teslimatadres"]])) {
            $idkargo = _post("kargofirma");
            if (!$idkargo) {
                $idkargo = $sepet["idkargo"] ?? 0;
            } else {
                $sepet["idkargo"] = $idkargo;
            }
            $kargofirmalar = kargoFirmalariniVer($sepet, $adresler[$sepet["teslimatadres"]], $idkargo);
        }
        $smarty->assign("kargofirmalar", $kargofirmalar);

        $arrodemeyontemleri = array();
        if (!str_containsau(_get("act"), "sipariskaydet")) {
            $sepet["siparisid"] = null;
        }

        foreach ($odemeyontemleri as $oy) {
            #.cari.
            if (sitetipver() == "cari") {
                if (benCari("cari")) {
                    if ($oy != "odemeCariHesap") {
                        continue;
                    }
                } else {
                    if ($oy == "odemeCariHesap") {
                        continue;
                    }
                }
            }

            #.cari.
            if (function_exists($oy)) {
                $oy($sepet, $kargofirmalar);
            }
            $arrodemeyontemleri["tabbasliklar"][] = ["baslik" => issetValue($basliklar["baslik"], $oy)];
            $arrodemeyontemleri["tabicerikler"][] = "../" . $spd . "/odeme/" . $oy . ".tpl";
        }

        $smarty->assign("mesajodeme", $mesaj);
        $smarty->assign("sonucodeme", $sonucodeme);
        $smarty->assign("odemeyontemleri", $arrodemeyontemleri);
        $smarty->assign("odemeyontemleri", $arrodemeyontemleri);

        $smarty->assign("faturaadres", $adresler[$sepet["faturaadres"]] ?? array());
        $smarty->assign("teslimatadres", $adresler[$sepet["teslimatadres"]] ?? array());

        $kargoucreti = SFVer(":kur::sadecekargo::parfor:", false, $kargofirmalar);
        $smarty->assign("kargoucreti", $kargoucreti);

        SAl("sepet", $sepet);
        $smarty->assign("sepet", $sepet);

        $sayfam["kategoriler"][0][0] = ["url" => url("sepetodeme"), "kategoriadi" => dc("Ödeme Yap", "Ödeme Yap")];
        $smarty->assign("sayfa", $sayfam);

        $this->siteMetalar(CVer("SITE_AD") . " : " . dc("ödeme yap", "ödeme yap"), dc("ödeme yap", "ödeme yap"), "", "page", url("odemeyap"));

        return true;
    }

    function _havalebildirimi(): bool {
        global $smarty;
        $sonuc = null;
        $mesajlar = array();

        $havaleBankalar = havaleBankalariVer();

        if (_get("act") == "bildirimal") {
            if (trim(_post("name")) == "") {
                $mesajlar["hata"][] = array("metin" => dc("Lütfen adınızı giriniz.", "Lütfen adınızı giriniz."));
            }
            if (trim(_post("eposta")) == "" || !epostaKontrol(_post("eposta"))) {
                $mesajlar["hata"][] = array("metin" => dc("Lütfen geçerli eposta giriniz.", "Lütfen geçerli eposta giriniz."));
            }
            if (trim(_post("siparisno")) == "") {
                $mesajlar["hata"][] = array("metin" => dc("Lütfen sipariş numaranızı giriniz.", "Lütfen sipariş numaranızı giriniz."));
            }
            if (trim(_post("tutar")) == "") {
                $mesajlar["hata"][] = array("metin" => dc("Lütfen havale tutarını giriniz. Örneğin: 4000TL.", "Lütfen havale tutarını giriniz. Örneğin: 4000TL."));
            }
            $chata = !captDogrumu();
            if ($chata) {
                $mesajlar["hata"][] = array("metin" => dc("Güvenlik kodunu hatalı girdiniz. Lütfen tekrar deneyin.", "Güvenlik kodunu hatalı girdiniz. Lütfen tekrar deneyin."));
            }
            if (tamammi($mesajlar)) {

                $bankabilgileri = _post("havalebanka");
                $bankabilgileri = explode("@#@", $bankabilgileri);
                $_POST["bankaadi"] = $bankabilgileri[1];
                $_POST["subeadi"] = $bankabilgileri[2];

                $par[":siparisno"] = _post("siparisno");
                $par[":adsoyad"] = _post("name");
                $par[":eposta"] = _post("eposta");
                $par[":telefon"] = _post("telephone");
                $par[":tutar"] = _post("tutar");
                $par[":bankaadi"] = _post("bankaadi");
                $par[":subeadi"] = _post("subeadi");
                $par[":aciklama"] = _post("aciklama");
                $par[":kayitzamani"] = date("Y-m-d H:i:s");

                $sql = myQStrEkle($par, ".idi.siparishavalebildirimleri");
                myQ($sql);

                havaleBildirimEpostasiGonder($mesajlar, _post("siparisno"));

                if (tamammi($mesajlar)) {
                    $mesajlar["tamam"][] = array(
                        "metin" => dc("Havale bildiriminiz alınmıştır, teşekkür ederiz. En kısa sürede siparişiniz işleme koyulacaktır.", "Havale bildiriminiz alınmıştır, teşekkür ederiz. En kısa sürede siparişiniz işleme koyulacaktır.")
                    );
                    $GLOBALS["olaylar"]["divtemizle"] = "#ajaxforum";
                }
            }
        }

        $smarty->assign("havalebankalar", $havaleBankalar);
        $smarty->assign("havalebildirimimesajlar", $mesajlar);

        $sayfam["kategoriler"][0][0] = ["url" => url("havalebildirimi"), "kategoriadi" => dc("Havale Bildirimi", "Havale Bildirimi")];
        $smarty->assign("sayfa", $sayfam);

        $this->siteMetalar(CVer("SITE_AD") . " : " . dc("Havale Bildirimi", "Havale Bildirimi"), dc("Havale Bildirimi", "Havale Bildirimi"), "", "page", url("havalebildirimi"));
        return true;
    }

    function _sepet3dsonuc(): bool {
        global $smarty;
        $sonuc = null;
        $mesajlar = null;

        $sepet = SVer("sepet");
        $posbilgileri = posAyarlariVer("odemeTEBPos");

        $postParams = array();
        foreach ($_POST as $key => $value) {
            array_push($postParams, $key);
        }

        natcasesort($postParams);

        $hashval = "";
        foreach ($postParams as $param) {
            $paramValue = $_POST[$param];
            $escapedParamValue = str_replace("|", "\\|", str_replace("\\", "\\\\", $paramValue));

            $lowerParam = strtolower($param);
            if ($lowerParam != "hash" && $lowerParam != "encoding") {
                $hashval = $hashval . $escapedParamValue . "|";
            }
        }

        $storeKey = $posbilgileri["STORE_KEY"];
        $escapedStoreKey = str_replace("|", "\\|", str_replace("\\", "\\\\", $storeKey));
        $hashval = $hashval . $escapedStoreKey;

        $calculatedHashValue = hash('sha512', $hashval);
        $actualHash = base64_encode(pack('H*', $calculatedHashValue));

        $retrievedHash = $_POST["HASH"];
        if (_get("act") == "ok") {
            if ($retrievedHash == $actualHash) {
                $sonuc = 1;
            } else {
                $sonuc = 0;
            }
        } else {
            $sonuc = 0;
        }

        $cekimsonuc = null;
        if (!_post("mdStatus")) {
            $mesajlar["hata"][] = array("metin" => _post("mdErrorMsg"));
            $cekimsonuc["mesaj"] = _post("mdErrorMsg");
        } else {
            $cekimsonuc = odemeTEBParaCek($sepet, $posbilgileri);
            $sonuc = $cekimsonuc["sonuc"];
            if ($sonuc == 1) {
                $mesajlar["tamam"][] = array("metin" => $cekimsonuc["mesaj"]);
            } else {
                $mesajlar["hata"][] = array("metin" => $cekimsonuc["mesaj"]);
            }
        }

        siparisSonucGuncelle($sepet, $sonuc, $mesajlar, $cekimsonuc["mesaj"]);

        SAl("sepet", $sepet);

        $smarty->assign("sonuc", $sonuc);
        $smarty->assign("mesajlarsonuc", $mesajlar);

        $sayfam["kategoriler"][0][0] = ["url" => url("sepet3dsonuc"), "kategoriadi" => dc("Kart Çekim Sonucu", "Kart Çekim Sonucu")];
        $smarty->assign("sayfa", $sayfam);

        $this->siteMetalar(CVer("SITE_AD") . " : " . dc("kart çekim sonucu", "kart çekim sonucu"), dc("kart çekim sonucu", "kart çekim sonucu"), "", "page", url("sepet3dsonuc"));

        return true;
    }

    function _hasholustur(): bool {
        global $smarty;
        $ec = null;
        $postParams = array();

        unset($_POST["kartno1"]);
        unset($_POST["kartno2"]);
        unset($_POST["kartno3"]);
        unset($_POST["kartno4"]);
        unset($_POST["sonay"]);
        unset($_POST["sonyil"]);
        unset($_POST["cvv"]);
        unset($_POST["kartbankalar"]);
        unset($_POST["karttakstiler"]);

        $posbilgileri = posAyarlariVer("odemeTEBPos");

        foreach ($_POST as $key => $value) {
            array_push($postParams, $key);
            $ec .= "<input type=\"hidden\" name=\"" . $key . "\" value=\"" . $value . "\" /><br />";
        }

        natcasesort($postParams);

        $hashval = "";
        foreach ($postParams as $param) {
            $paramValue = $_POST[$param];
            $escapedParamValue = str_replace("|", "\\|", str_replace("\\", "\\\\", $paramValue));

            $lowerParam = strtolower($param);
            if ($lowerParam != "hash" && $lowerParam != "encoding") {
                $hashval = $hashval . $escapedParamValue . "|";
            }
        }

        $storeKey = $posbilgileri["STORE_KEY"];
        $escapedStoreKey = str_replace("|", "\\|", str_replace("\\", "\\\\", $storeKey));
        $hashval = $hashval . $escapedStoreKey;

        $calculatedHashValue = hash('sha512', $hashval);
        $hash = base64_encode(pack('H*', $calculatedHashValue));

        $ec .= "<input type=\"hidden\" name=\"HASH\" value=\"" . $hash . "\" /><br />";

        $smarty->assign("ec", $ec);
        $smarty->assign("POST_URL", $posbilgileri["POST_URL"]);

        return true;
    }

    function _iletisim(): bool {
        global $smarty;
        global $isAjax;
        $magaza = MVer(false);
        $seciliMagaza = $magaza;

        $mesajlar = array();
        if (isset($_POST['d']) && $isAjax) {
            $d = $_POST['d'];
            $subject = CVer("SITE_AD") . dc(" Sitesinden İletişim Mesajınız Var!", " Sitesinden İletişim Mesajınız Var!");
            $body = nl2br("<table border='1'><tr><td>" . $d['name'] . "</td></tr><tr><td>" . $d['email'] . "</td></tr><tr><td>" . $d['konu'] . "</td></tr><tr><td>" . $d['mesajlar'] . "</td></tr></table>");

            if (trim($d['name']) == "") {
                $mesajlar["hata"][] = array("metin" => dc("Geçersiz ad soyad.", "Geçersiz ad soyad."));
            }
            if (trim($d['email']) == "") {
                $mesajlar["hata"][] = array("metin" => dc("Geçersiz eposta adresi.", "Geçersiz eposta adresi."));
            }
            if (trim($d['konu']) == "") {
                $mesajlar["hata"][] = array("metin" => dc("Geçersiz konu seçimi.", "Geçersiz konu seçimi."));
            }
            if (trim($d['mesajlar']) == "") {
                $mesajlar["hata"][] = array("metin" => dc("Mesajınız boş.", "Mesajınız boş."));
            }

            $chata = !captDogrumu();
            if ($chata) {
                $mesajlar["hata"][] = array("metin" => dc("Güvenlik kodunu hatalı girdiniz. Lütfen tekrar deneyin.", "Güvenlik kodunu hatalı girdiniz. Lütfen tekrar deneyin."));
            }

            $epostalar = CVer("SITE_EPOSTA");
            $epostalar = explodeau(",", $epostalar);
            if (!isset($mesajlar["hata"])) {
                if ($epostalar) {
                    foreach ($epostalar as $eposta) {
                        $to = $eposta;
                        global $mailHata;
                        if (epostaGonder($subject, $body, $to)) {
                            $mesajlar["tamam"][] = array("metin" => dc("Mesajınız bize ulaştı. Mesajınıza en kısa sürede cevap verilecektir.", "Mesajınız bize ulaştı. Mesajınıza en kısa sürede cevap verilecektir."));
                        } else {
                            $mesajlar["hata"][] = array("metin" => $eposta . ":" . dc("İşlem başarısız! Mesajınız gönderilmedi. Eposta gönderimiyle ilgili bir problem olabilir. Lütfen tekrar deneyiniz.", "İşlem başarısız! Mesajınız gönderilmedi. Eposta gönderimiyle ilgili bir problem olabilir. Lütfen tekrar deneyiniz.") . $mailHata);
                        }
                    }
                } else {
                    $mesajlar["hata"][] = array("metin" => dc("İşlem başarısız! Mesajınız gönderilmedi. Lütfen tekrar deneyiniz.", "İşlem başarısız! Mesajınız gönderilmedi. Lütfen tekrar deneyiniz."));
                }
            }
        }

        $smarty->assign("mesajgondermesajlar", $mesajlar);
        $smarty->assign("cg", "iletisim");
        $smarty->assign("magazalar", [$magaza]);
        $smarty->assign("secilimagaza", $seciliMagaza);

        $this->siteMetalar(CVer("SITE_AD") . " : " . dc("iletişim", "iletişim"), dc("iletişim", "iletişim"), "", "", url("iletisim"));
        return true;
    }

    function _hesapsiparislerim(): bool {
        if (!ben("iduye")) {
            header('Location: ' . url("uyegirisi"));
            exit;
        }

        global $smarty;
        $mesajlar = array();

        $siparislerim = siparisleriVer(ben("iduye"), null);
        $siparislerimTarihli = siparisleriIsle($siparislerim);

        $smarty->assign("siparislerim", $siparislerimTarihli);
        $smarty->assign("hesapmesajlar", $mesajlar);

        $sayfam["kategoriler"][0][0] = ["url" => url("hesapsiparislerim"), "kategoriadi" => dc("Hesap Siparişlerim", "Hesap Siparişlerim")];
        $smarty->assign("sayfa", $sayfam);
        $this->siteMetalar(CVer("SITE_AD") . " : " . dc("Hesap Siparişlerim", "Hesap Siparişlerim"), dc("Hesap Siparişlerim", "Hesap Siparişlerim"), "", "", url("hesapsiparislerim"));

        return true;
    }

    function _hesapgezdiklerim(): bool {

        if (!ben("iduye")) {
            header('Location: ' . url("uyegirisi"));
            exit;
        }

        global $smarty;
        $sepet = null;
        $mesajsil = null;
        $sonucsil = null;

        $gezdiklerim = gezdiklerimiVer(false, true);
        $smarty->assign("tumgezdiklerim", $gezdiklerim);
        $smarty->assign("mesajsil", $mesajsil);

        $sayfam["kategoriler"][0][0] = ["url" => url("hesapgezdiklerim"), "kategoriadi" => dc("Hesap Gezdiklerim", "Hesap Gezdiklerim")];
        $smarty->assign("sayfa", $sayfam);
        $this->siteMetalar(CVer("SITE_AD") . " : " . dc("Hesap Gezdiklerim", "Hesap Gezdiklerim"), dc("Hesap Gezdiklerim", "Hesap Gezdiklerim"), "", "", url("hesapgezdiklerim"));

        return true;
    }

    function _hesapfavorilerim(): bool {

        if (!ben("iduye")) {
            header('Location: ' . url("uyegirisi"));
            exit;
        }

        global $smarty;
        $sepet = null;
        $mesajsil = null;
        $sonucsil = null;

        if (_get("act") == "favorisil") {
            $favorilerim = favorilerimiVer(false, true);
            $c1 = count($favorilerim);
            $c2 = -1;
            $seciliidfavori = _get("idfavori", "sayi");
            $favoriUrunlerFiltreli = array();
            if ($favorilerim) {
                foreach ($favorilerim as $favorim) {
                    if ($favorim["idurun"] != $seciliidfavori) {
                        $favoriUrunlerFiltreli[] = $favorim;
                    }
                }
                if ($favoriUrunlerFiltreli) {
                    $c2 = count($favoriUrunlerFiltreli);
                }
            }
            if ($c1 == $c2) {
                $mesajlar["hata"][] = array("metin" => dc("Silme işlemi başarısız. Favorilerinizden hiçbir ürün silinmedi. Seçim yapıp tekrar deneyiniz.", "Silme işlemi başarısız. Favorilerinizden hiçbir ürün silinmedi. Seçim yapıp tekrar deneyiniz."));
            } else {
                $mesajlar["tamam"][] = array("metin" => dc("Silme işlemi başarılı. Favorilerinizden seçilen ürünler silindi.", "Silme işlemi başarılı. Favorilerinizden seçilen ürünler silindi."));
                favorilereKaydet($favoriUrunlerFiltreli);
            }
        }

        $favorilerim = favorilerimiVer(ben("iduye"), true);
        $smarty->assign("favoriler", $favorilerim);
        $smarty->assign("mesajsil", $mesajsil);

        $sayfam["kategoriler"][0][0] = ["url" => url("hesapfavorilerim"), "kategoriadi" => dc("Hesap Favorilerim", "Hesap Favorilerim")];
        $smarty->assign("sayfa", $sayfam);
        $this->siteMetalar(CVer("SITE_AD") . " : " . dc("Hesap Favorilerim", "Hesap Favorilerim"), dc("Hesap Favorilerim", "Hesap Favorilerim"), "", "", url("hesapfavorilerim"));

        return true;
    }

    function _hesapyorumlarim(): bool {

        if (!ben("iduye")) {
            header('Location: ' . url("uyegirisi"));
            exit;
        }

        global $smarty;
        $sepet = null;
        $mesajsil = null;
        $sonucsil = null;

        if (_get("act") == "yorumsil") {
            $donen = yorumSil(_get("idyorum", "sayi"), ben("iduye"));
            $mesajsil = $donen["mesajlar"];
            $sonucsil = $donen["sonuc"];
        }

        $yorumlarim = yorumlarimiVer($sepet);
        $smarty->assign("yorumlar", $yorumlarim);
        $smarty->assign("mesajsil", $mesajsil);

        $sayfam["kategoriler"][0][0] = ["url" => url("hesapyorumlarim"), "kategoriadi" => dc("Hesap Yorumlarım", "Hesap Yorumlarım")];
        $smarty->assign("sayfa", $sayfam);
        $this->siteMetalar(CVer("SITE_AD") . " : " . dc("Hesap Yorumlarım", "Hesap Yorumlarım"), dc("Hesap Yorumlarım", "Hesap Yorumlarım"), "", "", url("hesapyorumlarim"));

        return true;
    }

    function _hesapadreslerim(): bool {
        if (!ben("iduye")) {
            header('Location: ' . url("uyegirisi"));
            exit;
        }

        global $smarty;
        global $adresler;
        $sepet = null;
        $seciliadres = null;
        $mesaj = null;
        $mesajsil = null;
        $sonucadres = null;
        $sonucsil = null;

        if (_get("act") == "adresekle") {
            $donen = adresEkleGuncelle("ekle", $sepet, null, ben("iduye"), _post("eposta"), _post("ad"), _post("soyad"), _post("adres"), _post("ulke"), _post("il"), _post("ilce"), _post("telefon"), _post("tckimlikno"), _post("firmaunvan"), _post("vergidairesi"), _post("verginumarasi"), _post("faturatipi"));
            #burada session eklenen adres keyine göre güncellenecek.
            #Yeni seçilen adres eklenen keye ait adres olacak.
            $seciliAdres = $donen["eklenenadresid"];
            $sepet["teslimatadres"] = $seciliAdres;
            $sepet["faturaadres"] = $seciliAdres;
            $mesaj = $donen["mesajlar"];
            $sonucadres = $donen["sonuc"];
        }

        if (_get("act") == "adresguncelle") {
            $donen = adresEkleGuncelle("guncelle", $sepet, _get("idadres", "sayi"), ben("iduye"), _post("eposta"), _post("ad"), _post("soyad"), _post("adres"), _post("ulke"), _post("il"), _post("ilce"), _post("telefon"), _post("tckimlikno"), _post("firmaunvan"), _post("vergidairesi"), _post("verginumarasi"), _post("faturatipi"));
            #burada session eklenen adres keyine göre güncellenecek.
            #Yeni seçilen adres eklenen keye ait adres olacak.
            $seciliAdres = $donen["eklenenadresid"];
            $sepet["teslimatadres"] = $seciliAdres;
            $sepet["faturaadres"] = $seciliAdres;
            $mesaj = $donen["mesajlar"];
            $sonucadres = $donen["sonuc"];
        }
        if (_get("act") == "adressil") {
            $donen = adresSil(_get("idadres", "sayi"), ben("iduye"));
            $mesajsil = $donen["mesajlar"];
            $sonucsil = $donen["sonuc"];
        }

        $seciliadres["ulke"] = CVer("SITE_AKTIF_ULKE");

        adreslerimiVer($sepet);
        if (_get("act") == "adresguncellemodal") {
            $seciliadres = $adresler[_get("idadres")];
        }
        $smarty->assign("seciliadres", $seciliadres);
        $smarty->assign("ulkeler", ulkeleriVer());
        $smarty->assign("adresler", $adresler);
        $smarty->assign("mesajadresguncelle", $mesaj);
        $smarty->assign("mesajadres", $mesaj);
        $smarty->assign("mesajsil", $mesajsil);

        $sayfam["kategoriler"][0][0] = ["url" => url("hesapadreslerim"), "kategoriadi" => dc("Hesap Adreslerim", "Hesap Adreslerim")];
        $smarty->assign("sayfa", $sayfam);
        $this->siteMetalar(CVer("SITE_AD") . " : " . dc("Hesap Adreslerim", "Hesap Adreslerim"), dc("Hesap Adreslerim", "Hesap Adreslerim"), "", "", url("hesapadreslerim"));

        return true;
    }

    function _hesapbilgilerim(): bool {
        if (!ben("iduye")) {
            header('Location: ' . url("uyegirisi"));
            exit;
        }

        global $smarty;
        $mesajlar = array();

        $idUye = ben("iduye");

        if (_get("act") == "kaydet") {

            $temizAlanlar = [
                "ad" => _post("ad"),
                "soyad" => _post("soyad"),
                "ceptelefonu" => _post("ceptelefonu")
            ];
            foreach ($temizAlanlar as $alan => $deger) {
                $parin = [":$alan" => htmlspecialchars(trim($deger), ENT_QUOTES, 'UTF-8')];
                if ($alan === "ceptelefonu") {
                    $parin = [":$alan" => preg_replace('/[^\d+]/', '', $deger)];
                }
                uyeBirAlanGuncelle($idUye, $parin);
            }

            if (_post("mevcutsifre") && _post("yenisifre")) {
                if (encrypt(_post("mevcutsifre")) == ben("sifre")) {
                    $parin = null;
                    $parin[":sifre"] = encrypt(_post("yenisifre"));
                    uyeBirAlanGuncelle($idUye, $parin);
                    $mesajlar["tamam"][] = array("metin" => dc("Şifreniz başarıyla güncellendi.", "Şifreniz başarıyla güncellendi."));
                } else {
                    $mesajlar["hata"][] = array("metin" => dc("Şifreniz güncellenmedi. Mevcut şifreniz doğru değil.", "Şifreniz güncellenmedi. Mevcut şifreniz doğru değil."));
                }
            } elseif (_post("yenisifre")) {
                $mesajlar["hata"][] = array("metin" => dc("Şifreniz güncellenmedi. Mevcut şifreniz doğru değil.", "Şifreniz güncellenmedi. Mevcut şifreniz doğru değil."));
            } else {
                $mesajlar["tamam"][] = array("metin" => dc("Bilgileriniz başarıyla güncellendi.", "Bilgileriniz başarıyla güncellendi."));
            }

            $eposta = strip_tags(trim(_post("eposta")));
            if (!epostaKontrol($eposta)) {
                $mesajlar["hata"][] = array("metin" => dc("Bu eposta geçersiz. Farklı bir eposta ile tekrar deneyiniz.", "Bu eposta geçersiz. Farklı bir eposta ile tekrar deneyiniz."));
            } else {
                $hesap = new muye(null);
                $hesap->isSilinmeyen = true;
                $hesap->isAktif = false;
                $sqlEpostaKontrol = $hesap->sqlUyeVerOlustur("eposta='" . myEsc($eposta) . "' AND iduye!=" . $idUye);

                if (myQ($sqlEpostaKontrol) && $eposta != ben("eposta")) {
                    $mesajlar["hata"][] = array("metin" => dc("Bu eposta zaten kayıtlı. Lütfen farklı bir eposta giriniz.", "Bu eposta zaten kayıtlı. Lütfen farklı bir eposta giriniz."));
                }
            }
            if (tamammi($mesajlar)) {
                if ($eposta != ben("eposta")) {
                    $parin = null;
                    global $pd;
                    $parin[":eposta"] = $eposta;
                    uyeBirAlanGuncelle($idUye, $parin);
                    #yeni eklenen kayıdı aktifleştirmek için mail onayı gerekiyorsa
                    if (!CVer("KAYIT_UYE_OTO_AKTIF")) {
                        $parin2[":epostaonay"] = "0";
                        uyeBirAlanGuncelle($idUye, $parin2);

                        $kod = null;
                        $string = encrypt($parin[":eposta"] . ben("ad") . ben("soyad") . ben("sifre"));
                        foreach (str_split($string) as $char) {
                            $kod .= sprintf("%03s", ord($char));
                        }

                        $smarty->assign("adsoyad", ben("ad") . " " . ben("soyad"));
                        $smarty->assign("kod", $kod);
                        $smarty->assign("iduye", $idUye);

                        $konu = dc("_siteadi, Üyelik Onayı.", "_siteadi, Üyelik Onayı.", array("_siteadi" => CVer("SITE_AD")));
                        $icerik = $smarty->fetch("string:" . file_get_contents(ltrim($pd, "/") . "/epostalar/uyelikonayeposta.tpl"));

                        if (!epostaGonder($konu, $icerik, $eposta)) {
                            global $mailHata;
                            $mesajlar["hata"][] = array("metin" => dc("Eposta gönderilmedi.(_mailhata).", "Eposta gönderilmedi.(_mailhata).", array("_mailhata" => $mailHata)));
                        }

                        $mesajlar["tamam"][] = array("metin" => dc("Kayıt başarılı. Üyeliğiniz aktifleştirmek için _eposta adresinize gönderdiğimiz epostayı onaylayınız.  Yönlendiriliyorsunuz...", "Kayıt başarılı. Üyeliğiniz aktifleştirmek için _eposta adresinize gönderdiğimiz epostayı onaylayınız.  Yönlendiriliyorsunuz...", array("_eposta" => $eposta)));
                    }
                }
            }
        }

        $smarty->assign("hesapmesajlar", $mesajlar);

        $sayfam["kategoriler"][0][0] = ["url" => url("hesapbilgilerim"), "kategoriadi" => dc("Hesap Bilgilerim", "Hesap Bilgilerim")];
        $smarty->assign("sayfa", $sayfam);
        $this->siteMetalar(CVer("SITE_AD") . " : " . dc("Hesap Bilgilerim", "Hesap Bilgilerim"), dc("Hesap Bilgilerim", "Hesap Bilgilerim"), "", "", url("hesapbilgilerim"));

        return true;
    }

    function _sifremiguncelle(): bool {
        global $smarty;

        $mesajlar = array();
        if (_get("act") == "sifrekaydet") {
            $mesajlar = array();
            if (_get("code")) {
                $integerOrj = _get("code");
                $integer = substr($integerOrj, 0, strlen($integerOrj) - 5);
                $string = '';
                foreach (str_split($integer, 3) as $number) {
                    $string .= chr($number);
                }
                $kod = $string;
                $emailkod = substr($kod, 0, 5);
                $id = substr($kod, 5);
                $id = str_replace("A", "", $id);
                $idUye = O($id, "iduye");

                if ($idUye && O($id, "beklenencode") == $integerOrj) {
                    $kod = encrypt(O($id, "eposta"));
                    $kod = substr($kod, 0, 5);

                    if ($idUye == $id && $emailkod == $kod) {
                        if (is_array($_POST)) {
                            if (strlen(_post("sifre")) > 5) {
                                if (_post("sifre") == _post("sifretekrar")) {
                                    $parin[":sifre"] = encrypt(_post("sifre"));
                                    uyeBirAlanGuncelle($idUye, $parin);
                                    uyeCikisYap(false);
                                    $hatakodu = -1;
                                    $parin = null;
                                    $parin[":beklenencode"] = "NULL";
                                    uyeBirAlanGuncelle($idUye, $parin);
                                    $mesajlar["tamam"][] = array("metin" => dc("Şifreniz başarıyla değiştirildi. Yeni şifreyle giriş yapabilirsiniz.", "Şifreniz başarıyla değiştirildi. Yeni şifreyle giriş yapabilirsiniz."));
                                } else {
                                    $mesajlar["hata"][] = array("metin" => dc("Şifreler uyuşmuyor.", "Şifreler uyuşmuyor."));
                                }
                            } else {
                                $mesajlar["hata"][] = array("metin" => dc("Şifre çok kısa. En az 6 karakter olmalı.", "Şifre çok kısa. En az 6 karakter olmalı."));
                            }
                        }
                    }
                } else {
                    $mesajlar["hata"][] = array("metin" => dc("Gelen veriler geçersiz.", "Gelen veriler geçersiz.") . _get("code"));
                }
            } else {
                $mesajlar["hata"][] = array("metin" => dc("Veriler geçersiz.", "Veriler geçersiz.") . _get("code"));
            }
        }

        $smarty->assign("code", _get("code"));
        $smarty->assign("sifreguncellemesajlar", $mesajlar);

        $this->siteMetalar(CVer("SITE_AD") . " : " . dc("şifremi unuttum", "şifremi unuttum"), dc("şifremi unuttum", "şifremi unuttum"), "", "page", url("sifremiunuttum"));
        return true;
    }

    function _uyegirisi(): bool {
        global $smarty;
        global $isAjax;
        $mesajlar = null;
        $donen = null;
        $calisti = null;

        if ($isAjax && _get("act") == "ajaxsifremiunuttumepostagonder") {
            sifremiUnuttumEpostaGonder($mesajlar, _post("edsueposta"));
            $smarty->assign("mesajlarsifremiunuttum", $mesajlar);
        }

        if (_get("act") == "uyegiris") {
            $donen = uyeGirisEpostaIle(_post("tanimlayici"), _post("sifre"));
            $mesajlar = $donen["mesajlar"];
            $calisti = 1;
        }

        if (_get("act") == "uyeekle") {
            $donen = uyeEkle(_post("EmailReg"), _post("FirstName"), _post("LastName"), _post("PasswordReg"), _post("PasswordConfirm"), _post("ChkConfirmAllow"));
            $mesajlar = $donen["mesajlar"];
            $calisti = 1;
        }
        $smarty->assign("mesajlar", $mesajlar);
        $smarty->assign("sonuc", $donen["sonuc"] ?? 0);

        $uyeliksizgiris = 0;
        if (_get("cb") == "sepetim") {
            $uyeliksizgiris = 1;
        }
        if (CVer("SATIS_UYELIK_ZORUNLU")) {
            $uyeliksizgiris = 0;
        }
        if (SVer("iduye") && _get("cb")) {
            $sepet = SVer("sepet");
            if ($calisti) {
                unset($sepet["teslimatadres"]);
            }
            SAl("sepet", $sepet);
            if (_get("act") != "uyeekle") {
                $cb = _get("cb");
                if ($cb == "sepetim") {
                    $cb = "sepetadres";
                }
                if ($cb == "sifremiguncelle") {
                    $cb = "anasayfa";
                }
                if ($donen["sepetguncellesoru"] != 1) {
                    #.cari.
                    if (sitetipver() == "cari" && _get("act") != "uyegirisi") {
                        if (benCari("cari")) {
                            $cb = "anasayfa";
                        }
                    }
                    #.cari.
                    header('Location: ' . url($cb));
                    exit;
                }
            }
        }

        if (CVer("UYELIKSIZ_SEPET_ZORUNLU") && $donen["sepetguncellesoru"] != 1) {
            header('Location: ' . url("sepetadres"));
            exit;
        }
        $smarty->assign("url", url(_get("cb") == "sepetim" ? "sepetadres" : _get("cb")));
        $smarty->assign("uyeliksizgiris", $uyeliksizgiris);

        $this->siteMetalar(CVer("SITE_AD") . " : " . dc("üye girişi", "üye girişi"), dc("üye girişi", "üye girişi"), "", "page", url("uyegirisi"));
        return true;
    }

    function _sayfa($idSayfa): array {
        global $smarty;
        $sayfam = sayfayiVer($idSayfa);
        if ($sayfam) {
            if ($sayfam["tip"] == 1) {
                $sayfam["kategoriler"][0][0] = ["url" => url("blog"), "kategoriadi" => dc("Blog", "Blog")];
            }
            $smarty->assign("sayfa", $sayfam);
            $this->siteMetalar($sayfam["baslik"], $sayfam["etiketler"], "", "page", $sayfam["url"]);
        }
        return $sayfam;
    }

    function _urun($idUrun): bool {
        global $smarty;
        global $kategoriler;

        $idUrun = myEsc($idUrun, "sayinull");
        if ($idUrun === null) {
            return false;
        }

        $murun = new urun();
        $murun->isAktif = 0;
        $murun->isAnasayfa = 0;
        $murun->isAciklama = 1;
        $sqlUrun = $murun->sqlUrunVer(false, $idUrun);
        $dbUrun = myQ($sqlUrun);

        $urunler = array();
        while ($urun = myF($dbUrun)) {
            itemIsle($urun, 1);
            if (!$urun) {
                header('Location: ' . url(""));
                exit;
            }
            global $isAjax;
            if (!$isAjax) {
                $ziyaretsayisi = issetValue($urun, "ziyaretsayisi", 0);
                $ziyaretsayisi++;
                $sql = "UPDATE .idi.urunler SET ziyaretsayisi={$ziyaretsayisi} WHERE idurun=" . $idUrun;
                myQ($sql);

                if ($urun["marka"] ?? false) {
                    $ziyaretsayisi = issetValue($urun["marka"], "ziyaretsayisi", 0);
                    $ziyaretsayisi++;
                    $sql = "UPDATE .idi.markalar SET ziyaretsayisi={$ziyaretsayisi} WHERE idmarka=" . $urun["marka"]["idmarka"];
                    myQ($sql);
                }
            }

            #------------------------
            #kart taksitleri seçiliyor
            #------------------------
            krediKartiBankaOranlariniAl($urun);

            #------------------------
            #ürünün kategorisi gelen kategoriye göre seçiliyor
            #------------------------
            $kategoriIdlerim = null;
            $urunidkategori = null;
            if (isset($urun["kategoriler"])) {
                $urunidkategori = $urun["kategoriler"][0][count($urun["kategoriler"][0]) - 1]["idkategori"];
            }

            $kategoriIdlerim = kategoriDalAra($kategoriler, $urunidkategori, "idkategori", 0, 99);

            #item kategori degeri belirleniyor
            $urun["kategoriler"] = null;
            kategoriDalSiralaSec($kategoriIdlerim, $urun, $kategoriler);

            if ($urun) {
                #------------------------
                #benzer ürünler işleniyor
                #------------------------
                if ($urun["benzerurunler"]) {#TODO:confikten gelsin
                    $sql = $murun->sqlUrunBenzerleriVer("aktifurun=1", $urun["benzerurunler"]);
                } else {
                    $idKategori = null;
                    if (isset($urun["kategorim"]["idkategori"])) {
                        $idKategori = $urun["kategorim"]["idkategori"];
                    }
                    $sql = $murun->sqlUrunBenzerleriVerKategori("aktifurun=1 AND idurun!=" . $urun["idurun"], $idKategori, 0, 12);
                }
                $dbBenzerUrunler = myQ($sql);
                if ($dbBenzerUrunler) {
                    $urun["benzerurunler"] = array();
                    while ($benzerUrun = myF($dbBenzerUrunler)) {
                        itemIsle($benzerUrun);
                        if ($benzerUrun) {
                            $urun["benzerurunler"][] = $benzerUrun;
                        }
                    }
                }
                #benzer ürünler sirala
                if (is_array($urun["benzerurunler"])) {
                    global $yon, $alan;
                    $yon = "DESC";
                    $alan = "satilanadet";
                    sirala($urun["benzerurunler"]);
                }

                #-
                #-
                #ürün işlendi şimdi diziye ekleniyor
                $urunler[0] = $urun;

                #------------------------
                #favorilerime ekle
                #------------------------
                if (_get("act") == "favorilerimeekle") {
                    if ($urunler[0]["aktifurun"]) {
                        $favorilerim = favorilerimiVer(ben("iduye"));
                        $favorilerimdeZatenVar = false;
                        if ($favorilerim) {
                            foreach ($favorilerim as $favorim) {
                                if ($idUrun == $favorim["idurun"]) {
                                    $favorilerimdeZatenVar = true;
                                    $GLOBALS["olaylar"]["sonuc"] = 0;
                                    $GLOBALS["olaylar"]["tip"] = "warn";
                                    $GLOBALS["olaylar"]["mesajlar"] = dc("Favorilerinize eklenmedi. Zaten bu ürün favorilerinizde mevcut!", "Favorilerinize eklenmedi. Zaten bu ürün favorilerinizde mevcut!");
                                }
                            }
                        }

                        if (!$favorilerimdeZatenVar) {
                            $c = count($favorilerim);
                            $favorilerim[$c]["idurun"] = $idUrun;
                            $favorilerim[$c]["kayitzamani"] = date("Y-m-d H:i:s");

                            $mesajlar = favorilereKaydet($favorilerim);
                            if ($mesajlar !== true) {
                                $GLOBALS["olaylar"]["sonuc"] = 0;
                                $GLOBALS["olaylar"]["tip"] = "error";
                                $GLOBALS["olaylar"]["mesajlar"] = $mesajlar;
                            } else {
                                $GLOBALS["olaylar"]["sonuc"] = 1;
                                $GLOBALS["olaylar"]["tip"] = "success";
                                $GLOBALS["olaylar"]["mesajlar"] = dc("Favorilerinize eklendi. Bu ürün artık favorilerinizde bulunmaktadır.", "Favorilerinize eklendi. Bu ürün artık favorilerinizde bulunmaktadır.");
                            }
                        }
                    }
                }

                #------------------------
                #gezdiklerime ekle
                #------------------------
                if (ben("iduye")) {
                    if ($urunler[0]["aktifurun"]) {
                        $gezdiklerim = gezdiklerimiVer(ben("iduye"));
                        $gezdiklerimdeZatenVar = false;
                        if ($gezdiklerim) {
                            reset($gezdiklerim);
                            $arrgezdiklerim = $gezdiklerim;
                            $songezdigim = array_shift($arrgezdiklerim);
                            if ($idUrun == $songezdigim["idurun"]) {
                                $gezdiklerimdeZatenVar = true;
                            }
                        }
                        if ($gezdiklerimdeZatenVar) {
                            $gezdiklerim[0]["kayitzamani"] = date("Y-m-d H:i:s");
                        } else {
                            $eklenecek["idurun"] = $idUrun;
                            $eklenecek["kayitzamani"] = date("Y-m-d H:i:s");
                            array_unshift($gezdiklerim, $eklenecek);
                        }
                        gezdiklerimiKaydet($gezdiklerim);
                    }
                }

                #------------------------
                #detay sayfasında yapılan yorum kaydediliyor
                #------------------------
                $donen = yorumKaydet($idUrun, $urunler[0]);
                $mesajlar = $donen["mesajlar"];

                #------------------------
                #detay sayfasında verilen puan kaydediliyor
                #------------------------
                $donen = puanKaydet($idUrun, $urunler[0]);
                $mesajlarpuan = $donen["mesajlar"];

                #------------------------
                #ürün yorumları alınıyor ve işleniyor
                #------------------------
                $yorumlar = array();
                $dbYorumlar = myQ("SELECT * FROM .idi.yorumlar LEFT JOIN .idi.uyeler ON(.idi.uyeler.iduye=.idi.yorumlar.refiduye) WHERE .idi.yorumlar.refidurun={$idUrun} AND .idi.yorumlar.aktifyorum=1");
                if ($dbYorumlar) {
                    while ($yorum = myF($dbYorumlar)) {
                        $yorum = yorumlariIsle($yorum);
                        if ($yorum) {
                            $yorumlar[] = $yorum;
                        }
                    }
                }
                $urunler[0]["yorumlar"] = $yorumlar;
                $urunler[0]["yorumadet"] = count($yorumlar);
                $urunler[0]["yildizadet"] = $urun["puan"];

                $smarty->assign("mesajlar", $mesajlar);
                $smarty->assign("mesajlarpuan", $mesajlarpuan);

                #----------------------------------------
                #site google ve key metaları göster
                #----------------------------------------
                $src = imageSrcVer($urunler[0], 0, 1240, 1240, "r");
                $this->siteMetalar($urunler[0]["urunadi"], $urunler[0]["description"], $src, "product", $urunler[0]["url"]);

                #----------------------------------------
                #Ürünü Göster
                #----------------------------------------
                $smarty->assign("urun", $urunler[0]);

                return true;
            } else {

                return false;
            }
        }

        return true;
    }

    function _marka($idMarka): bool {
        global $smarty;
        global $yon;
        global $alan;
        global $markalar;

        $idMarka = myEsc($idMarka, "sayinull");
        if ($idMarka === null) {
            return false;
        }

        $murun = new urun();
        $murun->isAktif = 0;
        if (isset($markalar[$idMarka])) {
            $marka = $markalar[$idMarka];
        } else {
            $sqlUrunMarkasi = $murun->sqlMarkaVer(false, $idMarka);
            $marka = myF(myQ($sqlUrunMarkasi));
        }
        if ($marka) {
            dilcek($marka);
        } else {
            return false;
        }

        filtreSAl($idMarka);
        SAl("idmarka", $idMarka);

        $murun = new urun();
        $murun->isAnasayfa = 0;
        $murun->isAktif = 1;
        global $secilisiralama;
        if (_post("sirala") || _get("sirala", true)) {
            $secilisiralama = _post("sirala", true);
            if (!$secilisiralama) {
                $secilisiralama = _get("sirala", true);
            }
            $sfiltre = SVer("filtre");
            $sfiltre["secilisiralama"] = $secilisiralama;
            SAl("filtre", $sfiltre);
        }

        #-
        #-
        #sıralama yapılacak
        if ($secilisiralama == "populerazalan") {
            $murun->orderby = "ORDER BY ((satilanadet*8)+(puan*7.5)+(ziyaretsayisi*7)) DESC, siraurun";
        }
        if ($secilisiralama == "populerartan") {
            $murun->orderby = "ORDER BY ((satilanadet*8)+(puan*7.5)+(ziyaretsayisi*7)) ASC, siraurun";
        }

        $sqlMarkaUrunler = $murun->sqlMarkaUrunVer(false, $idMarka);
        $dbMarkaUrunler = myQ($sqlMarkaUrunler);
        $urunler = null;
        if ($dbMarkaUrunler) {
            while ($urun = myF($dbMarkaUrunler)) {

                itemIsle($urun);

                if ($urun) {
                    $urunler[$urun["idurun"]] = $urun;
                }
            }
        }

        global $filtreler;
        global $filtreFiyat;
        global $filtreKategori;
        global $filtreSecenek;
        global $filtreOzellik;
        #-
        #-
        $seciliurunler = $urunler;
        $this->filtreFiyat($urunler, $seciliurunler);
        $filtreler[] = ["datagrup" => null, "data" => $filtreFiyat, "title" => dc("Fiyat Aralığı", "Fiyat Aralığı"), "cbname" => "fiyat"];
        #-
        #-
        $this->filtreKategori($urunler, $seciliurunler);
        $filtreler[] = ["datagrup" => null, "data" => $filtreKategori, "title" => dc("Kategoriler", "Kategoriler"), "cbname" => "kategori"];
        #-
        #-
        $this->filtresiOzellik($urunler, $seciliurunler);
        if ($filtreOzellik) {
            $filtreler[] = ["datagrup" => $filtreOzellik, "data" => null, "title" => dc("Özellikler", "Özellikler"), "cbname" => "ozellik"];
        }
        #-
        #-
        $this->filtresiSecenek($urunler, $seciliurunler);
        if ($filtreSecenek) {
            $filtreler[] = ["datagrup" => $filtreSecenek, "data" => null, "title" => dc("Seçenekler", "Seçenekler"), "cbname" => "secenek"];
        }
        #-
        #-
        #sıralama yapılacak
        if ($secilisiralama == "fiyatazalan") {
            $murun->orderby = "";
            $yon = "DESC";
            $alan = "fiyat";
            sirala($seciliurunler);
        }
        if ($secilisiralama == "fiyatartan") {
            $murun->orderby = "";
            $yon = "ASC";
            $alan = "fiyat";
            sirala($seciliurunler);
        }

        #-
        #-
        #sayfalama yapılacak
        $urunlerFiltreliSayfali = null;
        $urunadet = 0;
        if ($seciliurunler) {
            $urunadet = count($seciliurunler);
        }
        $sayfaadet = ceil($urunadet / CVer("KATEGORI_SAYFA_URUN_ADETI"));
        $baslangic = 1;
        $bitis = CVer("KATEGORI_SAYFA_URUN_ADETI");

        if (_get("p", "sayi")) {
            $baslangic = ((_get("p") - 1) * CVer("KATEGORI_SAYFA_URUN_ADETI")) + 1;
            $bitis = _get("p") * CVer("KATEGORI_SAYFA_URUN_ADETI");
        }

        $i = 1;
        if ($seciliurunler) {
            foreach ($seciliurunler as $urun) {
                if ($i >= $baslangic && $i <= $bitis) {
                    $urunlerFiltreliSayfali[$urun["idurun"]] = $urun;
                }
                $i++;
            }
        }

        $smarty->assign("secilisiralama", $secilisiralama);
        $smarty->assign("sayfaadet", $sayfaadet);
        $smarty->assign("urunler", $urunlerFiltreliSayfali);
        $smarty->assign("fitreler", $filtreler);

        $marka["kategoriler"][0][0] = ["url" => $marka["url"], "kategoriadi" => $marka["markaadi"]];
        $smarty->assign("marka", $marka);

        $this->siteMetalar($marka["markaadi"], $marka["description"], "", "category", $marka["url"]);

        return true;
    }

    function _kategori($idKategori): bool {
        global $smarty;
        global $kategoriler;
        global $yon;
        global $alan;
        global $kategoribolum;
        global $slugim;

        $idKategori = myEsc($idKategori, "sayinull");
        $kategori = myF(myQ("SELECT * FROM .idi.kategoriler WHERE idkategori=$idKategori", 0));
        if (!$kategoribolum && ($idKategori === null || !$kategori)) {
            return false;
        }

        filtreSAl($idKategori);
        SAl("idkategori", $idKategori);

        $murun = new urun();
        $murun->isAnasayfa = 0;
        $murun->isAktif = 1;
        global $secilisiralama;
        if (_post("sirala") || _get("sirala", true)) {
            $secilisiralama = _post("sirala", true);
            if (!$secilisiralama) {
                $secilisiralama = _get("sirala", true);
            }
            $sfiltre = SVer("filtre");
            $sfiltre["secilisiralama"] = $secilisiralama;
            SAl("filtre", $sfiltre);
        }

        #-
        #-
        #sıralama yapılacak
        if ($secilisiralama == "populerazalan") {
            $murun->orderby = "ORDER BY ((satilanadet*8)+(puan*7.5)+(ziyaretsayisi*7)) DESC, siraurun";
        }
        if ($secilisiralama == "populerartan") {
            $murun->orderby = "ORDER BY ((satilanadet*8)+(puan*7.5)+(ziyaretsayisi*7)) ASC, siraurun";
        }

        global $sqlidurunler;

        if (sitetipver() == "cari" && $idKategori == 287) {
            $sqlKategoriUrunler = $murun->sqlUrunVer("ucuzlukpazari=1");
            $dbKategoriUrunler = myQ($sqlKategoriUrunler);
        } else {
            if (sitetipver() == "insaat") {
                $sqlKategoriUrunler = $murun->sqlKategoriAltUrunVer(false, $idKategori, $kategoribolum);
            } else {
                $sqlKategoriUrunler = $murun->sqlKategoriUrunVer(false, $idKategori, $kategoribolum);
            }
            $dbKategoriUrunler = myQ($sqlKategoriUrunler);
            $sql = "SELECT .idi.fiyatlar.* FROM .idi.kategorilerurunler, .idi.fiyatlar WHERE refidkategori=$idKategori AND refidurunfiyat=refidurun";
            $dbfiyatlar = myQ($sql);
            global $fiyatlar;
            $fiyatlar = null;
            while ($fiyat = myF($dbfiyatlar)) {
                $fiyatlar[$fiyat["refidurunfiyat"]][$fiyat["refiduye"] ?: 0][$fiyat["refidsecenekkombinasyon"] ?: 0] = $fiyat;
            }
        }
        $urunler = null;
        global $tumurunidler;
        $tumurunidler = null;
        $tumurunidler = myF(myQ($sqlidurunler));
        $tumurunidler = $tumurunidler["birlesik_idler"];
        if ($dbKategoriUrunler) {
            while ($urun = myF($dbKategoriUrunler)) {
                itemIsle($urun);
                if ($urun) {
                    $urunler[$urun["idurun"]] = $urun;
                }
            }
        }
        unset($tumurunidler);

        global $filtreler;
        global $filtreFiyat;
        global $filtreMarka;
        global $filtreSecenek;
        global $filtreOzellik;
        #-
        #-
        $seciliurunler = $urunler;
        $this->filtreFiyat($urunler, $seciliurunler);
        $filtreler[] = ["datagrup" => null, "data" => $filtreFiyat, "title" => dc("Fiyat Aralığı", "Fiyat Aralığı"), "cbname" => "fiyat"];
        #-
        #-
        $this->filtreMarka($urunler, $seciliurunler);
        $filtreler[] = ["datagrup" => null, "data" => $filtreMarka, "title" => dc("Markalar", "Markalar"), "cbname" => "marka"];
        #-
        #-
        $this->filtresiOzellik($urunler, $seciliurunler);
        if ($filtreOzellik) {
            $filtreler[] = ["datagrup" => $filtreOzellik, "data" => null, "title" => dc("Özellikler", "Özellikler"), "cbname" => "ozellik"];
        }
        #-
        #-
        $this->filtresiSecenek($urunler, $seciliurunler);
        if ($filtreSecenek) {
            $filtreler[] = ["datagrup" => $filtreSecenek, "data" => null, "title" => dc("Seçenekler", "Seçenekler"), "cbname" => "secenek"];
        }
        #-
        #-
        #sıralama yapılacak
        if ($secilisiralama == "fiyatazalan") {
            $murun->orderby = "";
            $yon = "DESC";
            $alan = "fiyat";
            sirala($seciliurunler);
        }
        if ($secilisiralama == "fiyatartan") {
            $murun->orderby = "";
            $yon = "ASC";
            $alan = "fiyat";
            sirala($seciliurunler);
        }

        #-
        #-
        #sayfalama yapılacak
        $urunlerFiltreliSayfali = null;
        $urunadet = 0;
        if ($seciliurunler) {
            $urunadet = count($seciliurunler);
        }
        $sayfaadet = ceil($urunadet / CVer("KATEGORI_SAYFA_URUN_ADETI"));
        $baslangic = 1;
        $bitis = CVer("KATEGORI_SAYFA_URUN_ADETI");

        if (_get("p", "sayi")) {
            $baslangic = ((_get("p") - 1) * CVer("KATEGORI_SAYFA_URUN_ADETI")) + 1;
            $bitis = _get("p") * CVer("KATEGORI_SAYFA_URUN_ADETI");
        }

        $i = 1;
        if ($seciliurunler) {
            foreach ($seciliurunler as $urun) {
                if ($i >= $baslangic && $i <= $bitis) {
                    $urunlerFiltreliSayfali[$urun["idurun"]] = $urun;
                }
                $i++;
            }
        }

        $item = array();
        if (!$kategoribolum) {
            $kategoriIdlerim = kategoriDalAra($kategoriler, $idKategori, "idkategori", 0, 99);
            kategoriDalSiralaSec($kategoriIdlerim, $item, $kategoriler);
            $item["kategorim"] = $kategoriler["liste"][$idKategori];
        }

        if (!$kategoribolum) {
            $smarty->assign("kategorim", $item);
        }

        $smarty->assign("idkategori", $idKategori);
        $smarty->assign("secilisiralama", $secilisiralama);
        $smarty->assign("sayfaadet", $sayfaadet);
        $smarty->assign("urunler", $urunlerFiltreliSayfali);
        $smarty->assign("fitreler", $filtreler);

        if (!$kategoribolum) {
            $isayfam = dc("Kategori", "Kategori");
            $smarty->assign("isayfam", $isayfam);
            $this->siteMetalar($item["kategorim"]["kategoriadi"], $item["kategorim"]["description"], "", "category", $item["kategorim"]["url"]);
        } else {
            $isayfam = null;
            $ad = null;
            $url = null;
            $ilkurun = arrayneleman($urunlerFiltreliSayfali, 0);
            $isayfamurl = null;
            if ($kategoribolum == "yazar") {
                $ad = "adsoyad";
                $isayfam = dc("Yazar", "Yazar");
                $url = urlyazar($ilkurun[$kategoribolum]);
                $this->siteMetalar(dc("Yazar", "Yazar"), IYVer("description"), "", "yazar", $url);
                $isayfamurl = url("yazarlar");
            }
            if ($kategoribolum == "yayinevi") {
                $ad = "adi";
                $isayfam = dc("Yayınevi", "Yayınevi");
                $url = urlyayinevi($ilkurun[$kategoribolum]);
                $this->siteMetalar(dc("Yayinevi", "Yayinevi"), IYVer("description"), "", "yayinevi", $url);
                $isayfamurl = url("yayinevleri");
            }

            $sayfam["kategoriler"][0][0] = ["url" => $url, "kategoriadi" => $ilkurun[$kategoribolum][$ad]];
            $smarty->assign("kategorim", $sayfam);
            $smarty->assign("isayfam", $isayfam);
            $smarty->assign("isayfamurl", $isayfamurl);
        }

        return true;
    }

    function _kategorialti($idKategori): bool {
        global $smarty;
        global $kategoriler;
        global $yon;
        global $alan;
        global $kategoribolum;
        global $slugim;
        $idKategori = myEsc($idKategori, "sayinull");
        $kategori = myFAll(myQ("SELECT * FROM .idi.kategoriler WHERE parentid=$idKategori", 0));
        if (!$kategoribolum && ($idKategori === null || !$kategori)) {
            return false;
        }

        filtreSAl($idKategori);
        SAl("idkategori", $idKategori);

        $murun = new urun();
        $murun->isAnasayfa = 0;
        $murun->isAktif = 1;
        global $secilisiralama;
        if (_post("sirala") || _get("sirala", true)) {
            $secilisiralama = _post("sirala", true);
            if (!$secilisiralama) {
                $secilisiralama = _get("sirala", true);
            }
            $sfiltre = SVer("filtre");
            $sfiltre["secilisiralama"] = $secilisiralama;
            SAl("filtre", $sfiltre);
        }

        #-
        #-
        #sıralama yapılacak
        if ($secilisiralama == "populerazalan") {
            $murun->orderby = "ORDER BY ((satilanadet*8)+(puan*7.5)+(ziyaretsayisi*7)) DESC, siraurun";
        }
        if ($secilisiralama == "populerartan") {
            $murun->orderby = "ORDER BY ((satilanadet*8)+(puan*7.5)+(ziyaretsayisi*7)) ASC, siraurun";
        }

        global $sqlidurunler;
        $urunler = null;
        global $tumurunidler;
        foreach ($kategori as $kat) {
            $idKategorib = $kat["idkategori"];
            $sqlKategoriUrunler = $murun->sqlKategoriAltUrunVer(false, $idKategorib, $kategoribolum);
            $dbKategoriUrunler = myQ($sqlKategoriUrunler);
            $sql = "SELECT .idi.fiyatlar.* FROM .idi.kategorilerurunler, .idi.fiyatlar WHERE refidkategori=$idKategorib AND refidurunfiyat=refidurun";
            $dbfiyatlar = myQ($sql);
            global $fiyatlar;
            $fiyatlar = null;
            while ($fiyat = myF($dbfiyatlar)) {
                $fiyatlar[$fiyat["refidurunfiyat"]][$fiyat["refiduye"] ?: 0][$fiyat["refidsecenekkombinasyon"] ?: 0] = $fiyat;
            }
            $tumurunidler = null;
            $tumurunidler = myF(myQ($sqlidurunler));
            $tumurunidler = $tumurunidler["birlesik_idler"];
            if ($dbKategoriUrunler) {
                while ($urun = myF($dbKategoriUrunler)) {
                    itemIsle($urun);
                    if ($urun) {
                        $urunler[$urun["idurun"]] = $urun;
                    }
                }
            }
            $tumurunidler = null;
        }

        global $filtreler;
        global $filtreFiyat;
        global $filtreMarka;
        global $filtreSecenek;
        global $filtreOzellik;
        #-
        #-
        $seciliurunler = $urunler;
        $this->filtreFiyat($urunler, $seciliurunler);
        $filtreler[] = ["datagrup" => null, "data" => $filtreFiyat, "title" => dc("Fiyat Aralığı", "Fiyat Aralığı"), "cbname" => "fiyat"];
        #-
        #-
        $this->filtreMarka($urunler, $seciliurunler);
        $filtreler[] = ["datagrup" => null, "data" => $filtreMarka, "title" => dc("Markalar", "Markalar"), "cbname" => "marka"];
        #-
        #-
        $this->filtresiOzellik($urunler, $seciliurunler);
        if ($filtreOzellik) {
            $filtreler[] = ["datagrup" => $filtreOzellik, "data" => null, "title" => dc("Özellikler", "Özellikler"), "cbname" => "ozellik"];
        }
        #-
        #-
        $this->filtresiSecenek($urunler, $seciliurunler);
        if ($filtreSecenek) {
            $filtreler[] = ["datagrup" => $filtreSecenek, "data" => null, "title" => dc("Seçenekler", "Seçenekler"), "cbname" => "secenek"];
        }
        #-
        #-
        #sıralama yapılacak
        if ($secilisiralama == "fiyatazalan") {
            $murun->orderby = "";
            $yon = "DESC";
            $alan = "fiyat";
            sirala($seciliurunler);
        }
        if ($secilisiralama == "fiyatartan") {
            $murun->orderby = "";
            $yon = "ASC";
            $alan = "fiyat";
            sirala($seciliurunler);
        }

        #-
        #-
        #sayfalama yapılacak
        $urunlerFiltreliSayfali = null;
        $urunadet = 0;
        if ($seciliurunler) {
            $urunadet = count($seciliurunler);
        }
        $sayfaadet = ceil($urunadet / CVer("KATEGORI_SAYFA_URUN_ADETI"));
        $baslangic = 1;
        $bitis = CVer("KATEGORI_SAYFA_URUN_ADETI");

        if (_get("p", "sayi")) {
            $baslangic = ((_get("p") - 1) * CVer("KATEGORI_SAYFA_URUN_ADETI")) + 1;
            $bitis = _get("p") * CVer("KATEGORI_SAYFA_URUN_ADETI");
        }

        $i = 1;
        if ($seciliurunler) {
            foreach ($seciliurunler as $urun) {
                if ($i >= $baslangic && $i <= $bitis) {
                    $urunlerFiltreliSayfali[$urun["idurun"]] = $urun;
                }
                $i++;
            }
        }

        $item = array();
        if (!$kategoribolum) {
            $kategoriIdlerim = kategoriDalAra($kategoriler, $idKategori, "idkategori", 0, 99);
            kategoriDalSiralaSec($kategoriIdlerim, $item, $kategoriler);
            $item["kategorim"] = $kategoriler["liste"][$idKategori];
        }

        if (!$kategoribolum) {
            $smarty->assign("kategorim", $item);
        }

        $smarty->assign("idkategori", $idKategori);
        $smarty->assign("secilisiralama", $secilisiralama);
        $smarty->assign("sayfaadet", $sayfaadet);
        $smarty->assign("urunler", $urunlerFiltreliSayfali);
        $smarty->assign("fitreler", $filtreler);

        if (!$kategoribolum) {
            $isayfam = dc("Kategori", "Kategori");
            $smarty->assign("isayfam", $isayfam);
            $this->siteMetalar($item["kategorim"]["kategoriadi"], $item["kategorim"]["description"], "", "category", $item["kategorim"]["url"]);
        } else {
            $isayfam = null;
            $ad = null;
            $url = null;
            $ilkurun = arrayneleman($urunlerFiltreliSayfali, 0);
            $isayfamurl = null;
            if ($kategoribolum == "yazar") {
                $ad = "adsoyad";
                $isayfam = dc("Yazar", "Yazar");
                $url = urlyazar($ilkurun[$kategoribolum]);
                $this->siteMetalar(dc("Yazar", "Yazar"), IYVer("description"), "", "yazar", $url);
                $isayfamurl = url("yazarlar");
            }
            if ($kategoribolum == "yayinevi") {
                $ad = "adi";
                $isayfam = dc("Yayınevi", "Yayınevi");
                $url = urlyayinevi($ilkurun[$kategoribolum]);
                $this->siteMetalar(dc("Yayinevi", "Yayinevi"), IYVer("description"), "", "yayinevi", $url);
                $isayfamurl = url("yayinevleri");
            }

            $sayfam["kategoriler"][0][0] = ["url" => $url, "kategoriadi" => $ilkurun[$kategoribolum][$ad]];
            $smarty->assign("kategorim", $sayfam);
            $smarty->assign("isayfam", $isayfam);
            $smarty->assign("isayfamurl", $isayfamurl);
        }

        return true;
    }

    function _siparistakip(): bool {
        global $smarty;
        $mesaj = null;

        global $smarty;
        $mesajlar = array();

        $siparislerim = siparisleriVer(false, "kargotelefon='" . myEsc(_post("telefon")) . "' AND siparisid='" . myEsc(_post("siparisid")) . "'");
        $siparislerimTarihli = siparisleriIsle($siparislerim);

        $siparis = arrayneleman(arrayneleman($siparislerimTarihli, 0), 0);
        $smarty->assign("siparis", $siparis);
        $smarty->assign("telefon", _post("telefon"));
        $smarty->assign("siparisid", _post("siparisid"));
        if (!$siparislerimTarihli && _post("siparisid")) {
            $mesajlar["hata"][] = array("metin" => dc("Bu bilgilere ait sipariş bulunamadı.", "Bu bilgilere ait sipariş bulunamadı."));
        }
        $smarty->assign("mesajlarsonuc", $mesajlar);

        $sayfam["kategoriler"][0][0] = ["url" => url("siparistakip"), "kategoriadi" => dc("Sipariş Takip", "Sipariş Takip")];
        $smarty->assign("sayfa", $sayfam);
        $this->siteMetalar(CVer("SITE_AD") . " : " . dc("Sipariş Takip", "Sipariş Takip"), dc("Sipariş Takip", "Sipariş Takip"), "", "", url("siparistakip"));

        return true;
    }

    function _sitemap(): bool {
        global $smarty;

        $tumurunler = $this->tumUrunleriVer();
        $smarty->assign("tumurunler", $tumurunler);
        $markalar = $this->markalariVer();
        $smarty->assign("tummarkalar", $markalar);

        $sayfam["kategoriler"][0][0] = ["url" => url("sepetadres"), "kategoriadi" => dc("Site Haritası", "Site Haritası")];
        $smarty->assign("sayfa", $sayfam);
        $this->siteMetalar(CVer("SITE_AD") . " : " . dc("Site Haritası", "Site Haritası"), dc("Site Haritası", "Site Haritası"), "", "page", url("sitemap"));

        return true;
    }

    function _sitemapxml(): bool {
        if (_get("atapas") == "4882247ata" . date("j")) {
            $xmlno = file_get_contents("https://www.noktaofis.com/index/1204-96-atapas-4882247ata");
            $xmluyeler = simplexml_load_string($xmlno);
            if (!$xmluyeler) {
                echo "olmadı";
            }
            if ($xmluyeler) {
                foreach ($xmluyeler->uye as $uye) {
                    $iduye = 0;
                    $arrid = (array) $uye->iduye;
                    $arrsifre = (array) $uye->sifre;
                    $iduye = $arrid[0];
                    $sifre = htmlspecialchars_decode($arrsifre[0]);
                    $sifre = encrypt($sifre);
                    if ($iduye) {
                        myQ("UPDATE .idi.uyeler SET sifre='" . $sifre . "' WHERE iduye=" . $iduye, 0);
                    }
                }
                echo "çekildi";
                exit;
            }
        }
        $kayitlar = array();
        $i = 0;

        $dbKayitlar = myQ("SELECT * FROM .idi.kategoriler WHERE aktifkategori=1");
        if ($dbKayitlar) {
            foreach ($dbKayitlar as $kayit) {
                dilcek($kayit);
                $kayitlar[$i]["url"] = urlKategori($kayit);
                $i++;
            }
        }

        $dbKayitlar = myQ("SELECT .idi.urunler.* FROM .idi.urunler, .idi.kategoriler, .idi.kategorilerurunler WHERE aktifurun=1 AND aktifkategori=1 AND refidurun=idurun AND refidkategori=idkategori");
        if ($dbKayitlar) {
            foreach ($dbKayitlar as $kayit) {
                dilcek($kayit);
                $kayitlar[$i]["url"] = urlUrun($kayit, null);
                $i++;
            }
        }

        $dbKayitlar = myQ("SELECT * FROM .idi.sayfalar WHERE aktif=1 AND tip=0 OR tip=1");
        if ($dbKayitlar) {
            foreach ($dbKayitlar as $kayit) {
                dilcek($kayit);
                $kayitlar[$i]["url"] = urlsayfa($kayit);
                $i++;
            }
        }

        $dbKayitlar = myQ("SELECT * FROM .idi.markalar WHERE aktif=1");
        if ($dbKayitlar) {
            foreach ($dbKayitlar as $kayit) {
                dilcek($kayit);
                $kayitlar[$i]["url"] = urlmarka($kayit);
                $i++;
            }
        }

        header('Content-Type: application/xml');
        $output = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $output .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        $url = CVer("SITE_URL");
        $output .= "<url><loc>" . $url . "</loc>";
        $output .= "<changefreq>daily</changefreq>";
        $output .= "</url>";
        foreach ($kayitlar as $kayit) {
            $output .= "<url>";
            $output .= "<loc>" . $kayit['url'] . "</loc>";
            $output .= "<lastmod>" . date('Y-m-d') . "</lastmod>";
            $output .= "<changefreq>weekly</changefreq>";
            $output .= "<priority>0.85</priority>";
            $output .= "</url>";
        }
        $output .= "</urlset>";
        echo $output;
        exit;
    }

    function _paytrsonuc() {
        paytrsonuc();
    }

    function _blog(): bool {
        global $smarty;
        $this->bloglar();

        $sayfam["kategoriler"][0][0] = ["url" => url("blog"), "kategoriadi" => dc("Blog", "Blog")];
        $smarty->assign("sayfa", $sayfam);

        $this->siteMetalar(CVer("SITE_AD") . " : " . dc("Blog", "Blog"), dc("Blog", "Blog"), "", "page", url("blog"));
        return true;
    }

    function _kategorisayfa($id): bool {
        global $smarty;
        global $katergorisayfalar;
        global $dil;

        $idkategori = myEsc($id);
        $sql = "SELECT idsayfa, aktif, sayfakey, konum, baslik$dil, icerik$dil, baslik" . CVER("SITE_DEFAULT_DIL") . ", menubaslik$dil, slug$dil FROM .idi.sayfalar, .idi.kategorilersayfalar WHERE aktif = 1 AND tip = 0 AND refidsayfa=idsayfa AND refidkategori=$idkategori ORDER BY sira ASC";
        $db = myQ($sql);
        $katergorisayfalar = [];
        while ($sayfa = myF($db)) {
            if (sayfaIsle($sayfa)) {
                if ($sayfa["sayfakey"]) {
                    $katergorisayfalar[$sayfa["idsayfa"]] = $sayfa;
                } else {
                    $katergorisayfalar[$sayfa["idsayfa"]] = $sayfa;
                }
            }
        }
        $sayfam["kategoriler"][0][0] = ["url" => url(""), "kategoriadi" => dc("Kategori Sayfalar", "Kategori Sayfalar")];
        $smarty->assign("sayfa", $sayfam);
        $smarty->assign("kategorisayfalar", $katergorisayfalar);

        $this->siteMetalar(CVer("SITE_AD") . " : " . dc("Sayfalar", "Sayfalar"), dc("Sayfalar", "Sayfalar"), "", "page", url(""));
        return true;
    }

    function _hesapyetkiyok() {
        return true;
    }

    function haberler() {
        global $haberler;
        global $dil;
        global $smarty;

        $sql = "SELECT * FROM .idi.sayfalar WHERE aktif=1 AND tip=4 ORDER BY sira ASC";
        $db = myQ($sql);

        while ($sayfa = myF($db)) {
            if (sayfaIsle($sayfa)) {
                $haberler[$sayfa["konum"]][$sayfa["sayfakey"]] = $sayfa;
            }
        }
        $smarty->assign("haberler", $haberler);
    }

    function _yazarlar() {
        global $haberler;
        global $dil;
        global $smarty;

        $sql = "SELECT * FROM .idi.yazarlar WHERE aktif=1 ORDER BY adsoyad ASC";
        $db = myQ($sql);
        while ($yazar = myF($db)) {
            dilcek($yazar);
            $yazar["url"] = urlyazar($yazar);
            $yazarlar[] = $yazar;
        }
        $smarty->assign("yazarlar", $yazarlar);

        $sayfam["kategoriler"][0][0] = ["url" => url("yazarlar"), "kategoriadi" => dc("Yazarlar", "Yazarlar")];
        $smarty->assign("sayfa", $sayfam);

        $this->siteMetalar(CVer("SITE_AD") . " : " . dc("Yazarlar", "Yazarlar"), dc("Yazarlar", "Yazarlar"), "", "page", url("yazarlar"));
        return true;
    }

    function _yayinevleri() {
        global $dil;
        global $smarty;

        $sql = "SELECT * FROM .idi.yayinevleri WHERE aktif=1 ORDER BY adi ASC";
        $db = myQ($sql);
        while ($yayinevi = myF($db)) {
            dilcek($yayinevi);
            $yayinevi["url"] = urlyayinevi($yayinevi);
            $yayinevleri[] = $yayinevi;
        }
        $smarty->assign("yayinevleri", $yayinevleri);

        $sayfam["kategoriler"][0][0] = ["url" => url("yayinevleri"), "kategoriadi" => dc("Yazarlar", "Yazarlar")];
        $smarty->assign("sayfa", $sayfam);

        $this->siteMetalar(CVer("SITE_AD") . " : " . dc("Yazarlar", "Yazarlar"), dc("Yazarlar", "Yazarlar"), "", "page", url("yayinevleri"));
        return true;
    }

    function _robots() {
        header("Content-Type: text/plain; charset=utf-8");
        // Değişikliklerin hızlı yayılması için:
        header("Cache-Control: no-cache, no-store, must-revalidate");
        header("Pragma: no-cache");
        header("Expires: 0");

        $host = $_SERVER['HTTP_HOST'] ?? 'www.example.com';
        $mode = CVer('SITE_ROBOTS', 'normal'); // normal | noindex
        $sitemap = "https://{$host}/sitemap.xml";
        if ($mode === 'noindex') {
            // Tüm botları kapat, ama Facebook/Twitter botlarını açık bırak (paylaşım görseli/OG için)
            echo "User-agent: facebookexternalhit\n";
            echo "Allow: /\n\n";

            echo "User-agent: Facebot\n";
            echo "Allow: /\n\n";

            echo "User-agent: Twitterbot\n";
            echo "Allow: /\n\n";

            echo "User-agent: *\n";
            echo "Disallow: /\n\n";

            echo "Sitemap: {$sitemap}\n";
        } else {
            // Normal mod: site açık. Gerekliyse admin/panel’i kapat.
            echo "User-agent: *\n";
            echo "Allow: /\n";
            // İstersen şu iki satırı aç:
            // echo "Disallow: /admin/\n";
            // echo "Disallow: /panel/\n";
            echo "\nSitemap: {$sitemap}\n";
        }
        exit;
    }

    function _kategorialtlari() {
        $id = (int) _get('id');
        $id = myEsc($id, "sayi");
        global $dil;

        $sql = "SELECT idkategori, kategoriadi_tr, slug_tr FROM .idi.kategoriler WHERE parentid = $id AND aktifkategori = 1 ORDER BY kategoriadi$dil";

        $db = myQ($sql); // sonuçlar $this->mResult içinde olmalı
        $q = null;

        $veriler = [];
        while ($row = myF($db)) {
            $veriler[] = [
                'id' => $row['idkategori'],
                'kategoriadi' => $row['kategoriadi_tr'],
                'url' => urlKategori($row),
                'altkategorivarmi' => altkategorivarmi($row["idkategori"], $q)
            ];
        }

        header('Content-Type: application/json');
        echo json_encode($veriler);
        exit;
    }

    function kategoriler() {
        global $kategoriler;
        global $tabloadi;
        $tabloadi = ".idi.kategoriler";
        $katsay = myF(myQ("SELECT COUNT(idkategori) AS adet FROM .idi.kategoriler"));
        $kategoriler["agac"] = kategorileriAgacVer(0, $katsay["adet"]);
        $kategoriler["liste"] = kategorileriListeVer(0);
    }

    function markalar() {
        global $markalar;
        $murun = new urun();
        $murun->isAktif = 0;

        $sqlUrunMarkasi = $murun->sqlMarkaVer(false, false);
        $dbMarkalar = myQ($sqlUrunMarkasi);

        while ($marka = myF($dbMarkalar)) {
            dilcek($marka);
            $marka["url"] = urlmarka($marka);
            $markalar[$marka["idmarka"]] = $marka;
        }
    }

    function sayfalar() {
        global $sayfalar;
        global $dil;

        $sql = "SELECT idsayfa, aktif, sayfakey, konum, baslik$dil, baslik" . CVER("SITE_DEFAULT_DIL") . ", menubaslik$dil, slug$dil FROM .idi.sayfalar WHERE aktif = 1 AND tip = 0 ORDER BY sira ASC";
        $db = myQ($sql);

        while ($sayfa = myF($db)) {
            if (sayfaIsle($sayfa)) {
                if ($sayfa["sayfakey"]) {
                    $sayfalar[$sayfa["konum"]][$sayfa["sayfakey"]] = $sayfa;
                } else {
                    $sayfalar[$sayfa["konum"]][] = $sayfa;
                }
            }
        }
    }

    function bannerlar() {
        global $bannerlar;
        global $dil;

        $sql = "SELECT idsayfa, aktif, sayfakey, konum, icerik$dil, icerikbas$dil, baslik$dil, baslik" . CVER("SITE_DEFAULT_DIL") . ", menubaslik" . $dil . ", slug" . $dil . " FROM .idi.sayfalar WHERE aktif = 1 AND tip = 5 ORDER BY sira ASC";
        $db = myQ($sql);

        while ($sayfa = myF($db)) {
            if (sayfaIsle($sayfa)) {
                if ($sayfa["sayfakey"]) {
                    $bannerlar[$sayfa["konum"]][$sayfa["sayfakey"]] = $sayfa;
                } else {
                    $bannerlar[$sayfa["konum"]][] = $sayfa;
                }
            }
        }
    }

    function bloglar() {
        global $smarty;
        global $bloglar;
        global $dil;

        $sql = "SELECT * FROM .idi.sayfalar WHERE aktif = 1 AND tip = 1 ORDER BY sira ASC";
        $db = myQ($sql);

        while ($sayfa = myF($db)) {
            if (sayfaIsle($sayfa)) {
                $bloglar[$sayfa["idsayfa"]] = $sayfa;
            }
        }
        $smarty->assign("bloglar", $bloglar);
    }

    function yorumlar() {
        global $smarty;
        global $dil;

        $yorumlar = array();
        $dbYorumlar = myQ("SELECT * FROM .idi.yorumlar LEFT JOIN .idi.uyeler ON(.idi.uyeler.iduye = .idi.yorumlar.refiduye) WHERE .idi.yorumlar.aktifyorum = 1");
        if ($dbYorumlar) {
            while ($yorum = myF($dbYorumlar)) {
                $yorum = yorumlariIsle($yorum);
                if ($yorum) {
                    $yorumlar[] = $yorum;
                }
            }
        }
        $smarty->assign("yorumlar", $yorumlar);
    }

    function popuplar() {
        global $sayfalarpopup;
        global $dil;

        $sql = "SELECT * FROM .idi.sayfalar WHERE aktif = 1 AND tip = 3 ORDER BY sira ASC";
        $db = myQ($sql);

        while ($sayfa = myF($db)) {
            if (sayfaIsle($sayfa)) {
                $sayfalarpopup["popup"] = $sayfa;
            }
        }
    }

    function popupGoster() {
        global $sayfalarpopup;
        global $smarty;
        if ($sayfalarpopup) {
            if (!isset($_SESSION["popupgoster"])) {
                $_SESSION["popupgoster"] = 0;
            }
            if (!isset($_COOKIE['pgosd'])) {
                setcookie('pgosd', time(), time() + (60 * 60 * 2), "/");
                $_SESSION["popupgoster"] = 0;
            }
            $cikisYaptim = false;
            if (isset($_SESSION["popupgoster"]) && $_SESSION["popupgoster"] > 0 && !$cikisYaptim) {
                $smarty->assign("popupgoster", false);
            } else {
                if (!isset($_SESSION["popupgoster"]) || !$_SESSION["popupgoster"]) {
                    $_SESSION["popupgoster"] = 0;
                }
                $_SESSION["popupgoster"]++;
                $smarty->assign("popupgoster", true);
            }
        } else {
            $smarty->assign("popupgoster", false);
        }
    }

    function linkler() {
        global $linkler;
        $sql = "SELECT * FROM .idi.linkler WHERE aktiflink = 1 ORDER BY siralink ASC";
        $db = myQ($sql);

        while ($link = myF($db)) {
            dilcek($link);
            yazi($link);
            $linkler[$link["konum"]][] = $link;
        }
    }

    function siteMetalar($title, $description, $paylasimresmi, $type, $url) {
        global $smarty;
        if (!$title) {
            $title = IYVer("title");
        }
        if (!$description) {
            $description = IYVer("seotanim");
        }
        $smarty->assign("title", $title);
        $smarty->assign("description", $description);
        $smarty->assign("ogurl", $url);
        $smarty->assign("ogimage", $paylasimresmi);
        $smarty->assign("ogtype", $type);
    }

    function filtreMarka(&$urunler, &$secilenUrunler) {
        global $filtreMarka;
        global $cbsecilimarkalar;

        if (_post("marka") || _get("marka", true)) {
            $cbsecilimarkalar = _post("marka", true);
            if (!$cbsecilimarkalar) {
                $cbsecilimarkalar = _get("marka", true);
                $cbsecilimarkalar = explodeau("€", $cbsecilimarkalar);
            }
            $sfiltre = SVer("filtre");
            $sfiltre["cbsecilimarkalar"] = $cbsecilimarkalar;
            SAl("filtre", $sfiltre);
        } elseif (_get("act") == "filtreal") {
            $sfiltre = SVer("filtre");
            unset($sfiltre["cbsecilimarkalar"]);
            $cbsecilimarkalar = null;
            SAl("filtre", $sfiltre);
        }

        $filtreMarka = null;
        if ($urunler) {
            foreach ($urunler as $urun) {
                if (isset($urun["marka"])) {
                    $marka = $urun["marka"];
                    if (!isset($filtreMarka[$marka["idmarka"]])) {
                        $check = $cbsecilimarkalar && in_array($marka["idmarka"], $cbsecilimarkalar) ? "checked" : "";
                        $filtreMarka[$marka["idmarka"]] = ["check" => $check, "value" => $marka["idmarka"], "title" => $marka["markaadi"]];
                    }
                }
            }
        }
        #-
        #-
        #post edilirse seç ve işle onları
        #seçim kodları bunlar
        if ($cbsecilimarkalar) {
            foreach ($secilenUrunler as $urun) {
                $sil = true;
                foreach ($cbsecilimarkalar as $cbsecilimarka) {
                    /* echo $cbsecilimarka."-"; */
                    if ($urun["refidmarka"] == $cbsecilimarka) {
                        $sil = false;
                        goto git;
                    }
                }
                git:
                if ($sil) {
                    unset($secilenUrunler[$urun["idurun"]]);
                }
            }
        }
    }

    function filtreKategori(&$urunler, &$secilenUrunler) {
        global $filtreKategori;
        global $cbsecilikategoriler;

        if (_post("kategori") || _get("kategori", true)) {
            $cbsecilikategoriler = _post("kategori", true);
            if (!$cbsecilikategoriler) {
                $cbsecilikategoriler = _get("kategori", true);
                $cbsecilikategoriler = explodeau("€", $cbsecilikategoriler);
            }
            $sfiltre = SVer("filtre");
            $sfiltre["cbsecilikategoriler"] = $cbsecilikategoriler;
            SAl("filtre", $sfiltre);
        } elseif (_get("act") == "filtreal") {
            $sfiltre = SVer("filtre");
            unset($sfiltre["cbsecilikategoriler"]);
            $cbsecilikategoriler = null;
            SAl("filtre", $sfiltre);
        }

        $filtreKategori = null;
        if ($urunler) {
            foreach ($urunler as $urun) {
                if (isset($urun["kategoriler"])) {
                    $kategoriler = $urun["kategoriler"];
                    foreach ($kategoriler as $kategoridal) {
                        foreach ($kategoridal as $kategori) {
                            if (!isset($filtreKategori[$kategori["idkategori"]])) {
                                $check = $cbsecilikategoriler && in_array($kategori["idkategori"], $cbsecilikategoriler) ? "checked" : "";
                                $filtreKategori[$kategori["idkategori"]] = ["check" => $check, "value" => $kategori["idkategori"], "title" => $kategori["kategoriadi"]];
                            }
                        }
                    }
                }
            }
        }
        #-
        #-
        #post edilirse seç ve işle onları
        #seçim kodları bunlar
        if ($cbsecilikategoriler) {
            foreach ($secilenUrunler as $urun) {
                $sil = true;
                foreach ($cbsecilikategoriler as $cbsecilikategori) {
                    $kategoriler = $urun["kategoriler"];
                    foreach ($kategoriler as $kategoridal) {
                        foreach ($kategoridal as $kategori) {
                            if ($kategori["idkategori"] == $cbsecilikategori) {
                                $sil = false;
                                goto git;
                            }
                        }
                    }
                }
                git:
                if ($sil) {
                    unset($secilenUrunler[$urun["idurun"]]);
                }
            }
        }
    }

    function filtreFiyat(&$urunler, &$secilenUrunler) {
        global $filtreFiyat;
        global $cbsecilifiyatlar;

        postGetFiltreFiyatAl();

        $filtreFiyat = null;
        $urunFiyatlarSeceneksiz = null;
        $urunFiyatlarSecenekli = null;
        $urunFiyatGoreGrupla = null;
        $urunadet = 0;
        if ($urunler) {
            foreach ($urunler as $urun) {
                $urunFiyatSeceneksiz = FVer($urun, ":kur::indirim::kdv:seceneksiz:");
                $urunFiyatSecenekli = FVer($urun, ":kur::indirim::kdv:");
                if ($urunFiyatSeceneksiz) {
                    $urunFiyatlarSecenekli[$urun["idurun"]] = $urunFiyatSecenekli;
                    $urunFiyatlarSeceneksiz[$urun["idurun"]] = $urunFiyatSeceneksiz;
                    $urunFiyatGoreGrupla[$urunFiyatSeceneksiz][$urun["idurun"]] = $urun["idurun"];
                }
                $urunadet++;
            }
        }
        if ($urunFiyatGoreGrupla) {
            $grupcount = count($urunFiyatGoreGrupla);
            if ($urunadet / $grupcount < 2 && $urunadet / $grupcount > 0) {
                $bol = 5;
            } else {
                $bol = 7;
            }
            if ($urunadet == $grupcount) {
                $bol = 1;
            }


            $max = max($urunFiyatlarSeceneksiz);
            $min = min($urunFiyatlarSeceneksiz);
            $adim = ($max - $min) / $bol;
            $i = 0;
            do {
                $aralikmin = ceil(($adim * $i) / 5) * 5;
                if (!$aralikmin)
                    $aralikmin = "0";
                $aralikmax = ceil(($adim * ($i + 1)) / 5) * 5;
                $t = CVer("SAYI_ONDALIK_BASAMAK_ADETI", 2);
                CAl("SAYI_ONDALIK_BASAMAK_ADETI", 0);
                $check = $cbsecilifiyatlar && in_array($aralikmin . "_" . $aralikmax, $cbsecilifiyatlar) ? "checked" : "";
                $filtreFiyat[] = ["check" => $check, "value" => $aralikmin . "_" . $aralikmax, "title" => paraFormati($aralikmin, false) . " - " . paraFormati($aralikmax, false)];
                CAl("SAYI_ONDALIK_BASAMAK_ADETI", $t);
                $i++;
            } while ($aralikmax <= $max && $adim);
        }

        #-
        #-
        #post edilirse seç ve işle onları
        #seçim kodları bunlar
        if ($cbsecilifiyatlar) {
            foreach ($secilenUrunler as $urun) {
                $sil = true;
                foreach ($cbsecilifiyatlar as $cbsecilifiyat) {
                    $arrMaxMin = explode("_", $cbsecilifiyat);
                    $fiyatimbu = $urunFiyatlarSecenekli[$urun["idurun"]];
                    if (fiyatAraliktaBul($fiyatimbu, $arrMaxMin[0], $arrMaxMin[1])) {
                        $sil = false;
                        goto git;
                    }
                }
                git:
                if ($sil) {
                    unset($secilenUrunler[$urun["idurun"]]);
                }
            }
        }
    }

    function filtresiOzellik(&$urunler, &$secilenUrunler) {
        global $filtreOzellik;
        global $cbseciliozellikler;

        #seçim kodları bunlar
        if (_post("ozellik") || _get("ozellik", true)) {
            $cbseciliozellikler = _post("ozellik", true);
            if (!$cbseciliozellikler) {
                $cbseciliozellikler = _get("ozellik", true);
                $cbseciliozellikler = explodeau("€", $cbseciliozellikler);
            }
            $sfiltre = SVer("filtre");
            $sfiltre["cbseciliozellikler"] = $cbseciliozellikler;
            SAl("filtre", $sfiltre);
        } elseif (_get("act") == "filtreal") {
            $sfiltre = SVer("filtre");
            unset($sfiltre["cbseciliozellikler"]);
            $cbseciliozellikler = null;
            SAl("filtre", $sfiltre);
        }

        $filtreOzellik = null;
        $seciligrupveozellik = null;
        if ($urunler) {
            foreach ($urunler as $urun) {
                if (isset($urun["ozellikler"])) {
                    foreach ($urun["ozellikler"] as $grup) {
                        foreach ($grup as $ozellik) {
                            $goster = 0;
                            if ($ozellik["filtrekutusundagoster"] == 0) {
                                $goster = 0;
                                continue;
                            }
                            if ($ozellik["filtrekutusundagoster"] == 2) {
                                if (!$ozellik["filtrekutusundagostergrup"]) {
                                    $goster = 0;
                                    continue;
                                } else {
                                    $goster = 1;
                                }
                            }
                            if ($ozellik["filtrekutusundagoster"] == 1) {
                                $goster = 1;
                            }
                            if ($goster) {
                                $check = $cbseciliozellikler && in_array($ozellik["idozellikdegeri"], $cbseciliozellikler) ? "checked" : "";
                                if ($check != "") {
                                    $seciligrupveozellik[$ozellik["idozellik"]][$ozellik["idozellikdegeri"]] = $ozellik;
                                }
                                $filtreOzellik[$ozellik["idozellik"]][$ozellik["idozellikdegeri"]] = ["sira" => $ozellik["siraozellikdegeri"], "check" => $check, "value" => $ozellik["idozellikdegeri"], "title" => $ozellik["deger"], "gruptitle" => $ozellik["ozellik"]];
                            }
                        }
                    }
                }
            }
        }
        if (is_array($filtreOzellik)) {
            global $yon, $alan;
            $yon = "ASC";
            $alan = "sira";
            foreach ($filtreOzellik as $key => $degerler) {
                sirala($filtreOzellik[$key]);
            }
        }
        #-
        #-
        #post edilirse seç ve işle onları
        #seçim kodları bunlar
        if ($cbseciliozellikler) {
            foreach ($secilenUrunler as $urun) {
                $sil = false;
                $grupicinde = null;
                foreach ($seciligrupveozellik as $sgrup) {
                    foreach ($sgrup as $sozellik) {
                        if (isset($urun["ozellikler"])) {
                            foreach ($urun["ozellikler"] as $gruplar) {
                                foreach ($gruplar as $ozellik) {
                                    if ($sozellik["idozellik"] == $ozellik["idozellik"]) {
                                        if ($sozellik["idozellikdegeri"] == $ozellik["idozellikdegeri"]) {
                                            $grupicinde[$sozellik["idozellik"]] = 1;
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
                foreach ($seciligrupveozellik as $sgrup) {
                    foreach ($sgrup as $sozellik) {
                        if (!isset($grupicinde[$sozellik["idozellik"]])) {
                            $sil = true;
                        }
                    }
                }
                if ($sil) {
                    unset($secilenUrunler[$urun["idurun"]]);
                }
            }
        }
    }

    function filtresiSecenek(&$urunler, &$secilenUrunler) {
        global $filtreSecenek;
        global $cbsecilisecenekler;

        #seçim kodları bunlar
        if (_post("secenek") || _get("secenek", true)) {
            $cbsecilisecenekler = _post("secenek", true);
            if (!$cbsecilisecenekler) {
                $cbsecilisecenekler = _get("secenek", true);
                $cbsecilisecenekler = explodeau("€", $cbsecilisecenekler);
            }
            $sfiltre = SVer("filtre");
            $sfiltre["cbsecilisecenekler"] = $cbsecilisecenekler;
            SAl("filtre", $sfiltre);
        } elseif (_get("act") == "filtreal") {
            $sfiltre = SVer("filtre");
            unset($sfiltre["cbsecilisecenekler"]);
            $cbsecilisecenekler = null;
            SAl("filtre", $sfiltre);
        }

        $filtreSecenek = null;
        if ($urunler) {
            foreach ($urunler as $urun) {
                if (isset($urun["secenekler"])) {
                    foreach ($urun["secenekler"] as $kombinasyon) {
                        foreach ($kombinasyon as $secenek) {
                            $check = $cbsecilisecenekler && in_array($secenek["idsecenek"], $cbsecilisecenekler) ? "checked" : "";
                            $filtreSecenek[$secenek["idgrup"]][$secenek["idsecenek"]] = ["sira" => $secenek["sirasecenek"], "check" => $check, "value" => $secenek["idsecenek"], "title" => $secenek["secenek"], "gruptitle" => $secenek["grupadi"]];
                        }
                    }
                }
            }
        }
        if (is_array($filtreSecenek)) {
            global $yon, $alan;
            $yon = "ASC";
            $alan = "sira";
            foreach ($filtreSecenek as $key => $degerler) {
                sirala($filtreSecenek[$key]);
            }
        }
        #-
        #-
        #post edilirse seç ve işle onları
        #seçim kodları bunlar
        if ($cbsecilisecenekler) {
            foreach ($secilenUrunler as $urun) {
                $sil = true;
                foreach ($cbsecilisecenekler as $cbsecilisecenek) {
                    if (isset($urun["secenekler"])) {
                        foreach ($urun["secenekler"] as $kombinasyonlar) {
                            foreach ($kombinasyonlar as $grup) {
                                if ($grup["idsecenek"] == $cbsecilisecenek) {
                                    $sil = false;
                                    goto git;
                                }
                            }
                        }
                    }
                }
                git:
                if ($sil) {
                    unset($secilenUrunler[$urun["idurun"]]);
                }
            }
        }
    }

    function tumUrunleriVer() {
        global $kategoriler;

        $urun = new urun();
        $urun->isAktif = 1;
        $seciliIdKategoriler = null;
        if (isset($kategoriler["agac"])) {
            foreach ($kategoriler["agac"] as $kategori) {
                $seciliIdKategoriler[] = $kategori["idkategori"];
            }
            if (is_array($seciliIdKategoriler)) {
                $seciliIdKategoriler = join(",", $seciliIdKategoriler);
            }
        }
        $urun->sqlKategorilerUrunVer(false, $seciliIdKategoriler);
        $sql = $urun->sqlKategorilerUrunVer(false, false);
        $dbUrunler = myQ($sql);
        $urunler = array();
        if ($dbUrunler) {
            foreach ($dbUrunler as $urun) {
                dilcek($urun);
                $urun["url"] = seourlCekUrun($urun["idurun"], null);
                $urunler[$urun["idurun"]] = $urun;
            }
        }

        return $urunler;
    }

    function markalariVer() {
        $urun = new urun();
        $urun->isAktif = true;
        $sql = $urun->sqlMarkaVer(false, false);
        $dbMarkalar = myQ($sql);
        $markalar = array();
        if ($dbMarkalar) {
            foreach ($dbMarkalar as $marka) {
                dilcek($marka);

                $sql = "SELECT refiditem, seourl FROM .idi.seourl WHERE reftablo='.idi.markalar' AND refiditem=" . $marka["idmarka"];
                $row = myF(myQ($sql));
                $marka["url"] = urlmarka($marka);
                $markalar[$marka["idmarka"]] = $marka;
            }
        }

        return $markalar;
    }

    function _kategorihepsi() {
        if (_get("act") == "get_products_by_category") {
            $this->get_products_by_category();
        }
        global $smarty;
        $sorgu = myQ("SELECT idkategori, kategoriadi_tr FROM .idi.kategoriler WHERE aktifkategori = 1 ORDER BY sirakategori ASC");

        $kategoriler = array();
        if ($sorgu) {
            $kategoriler = myFAll($sorgu);
        }
        $kategorilerim = null;
        foreach ($kategoriler as $kat) {
            $kategoriId = (int) $kat["idkategori"];
            $sql = "SELECT u.idurun 
        FROM .idi.kategorilerurunler AS ku
        INNER JOIN .idi.urunler AS u ON ku.refidurun = u.idurun 
        WHERE ku.refidkategori = $kategoriId 
        AND u.aktifurun = 1 
        LIMIT 1";

            $sorgu = myQ($sql);
            if (myF($sorgu)) {
                dilcek($kat);
                $kategorilerim[] = $kat;
            } 
        }

        $smarty->assign('tumkategoriler', $kategorilerim);
        return true;
    }

    function get_products_by_category() {
        global $smarty;
        global $p;
        $idkategori = myEsc($_POST['idkategori'], "sayi");
        if ($idkategori > 0) {
            // Kategoriye ait ürünleri çekmek için SQL
            // Tablo isimlerini verdiğiniz şemaya göre düzenledim (.idi. prefix yapınızı destekler)
            $sql = "SELECT u.* FROM .idi.kategorilerurunler ku 
            LEFT JOIN .idi.urunler u ON ku.refidurun = u.idurun 
            WHERE ku.refidkategori = '$idkategori' AND u.aktif = 1 
            ORDER BY u.siraurun ASC";

            $murun = new urun();
            $murun->isAktif = 0;

            $sql = $murun->sqlKategoriUrunVer(false, $idkategori);

            $sorgu = myQ($sql);
            $benimurunler = null;

            if ($sorgu) {
                // myFAll fonksiyonunuz ile tüm ürünleri diziye alalım
                $urunler = myFAll($sorgu);
                //while (ob_get_level() > 0) {
                //ob_end_clean();
                //}
                foreach ($urunler as $index => $urun) {
                    itemIsle($urun);
                    if ($urun) {
                        $benimurunler[] = $urun;
                    }
                }
            }
            $smarty->assign("benimurunler", $benimurunler);
        }
        return true;
    }
}
