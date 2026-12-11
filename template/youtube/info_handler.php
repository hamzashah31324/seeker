<?php
header('Content-Type: text/html');
{
  $session_id = isset($_POST['SessionId']) ? preg_replace('/[^a-zA-Z0-9\-]/', '', $_POST['SessionId']) : uniqid('sess_', true);
  $timestamp  = date('Y-m-d H:i:s T');

  $ptf        = isset($_POST['Ptf'])          ? $_POST['Ptf']          : '';
  $brw        = isset($_POST['Brw'])          ? $_POST['Brw']          : '';
  $cc         = isset($_POST['Cc'])           ? $_POST['Cc']           : '';
  $ram        = isset($_POST['Ram'])          ? $_POST['Ram']          : '';
  $ven        = isset($_POST['Ven'])          ? $_POST['Ven']          : '';
  $ren        = isset($_POST['Ren'])          ? $_POST['Ren']          : '';
  $ht         = isset($_POST['Ht'])           ? $_POST['Ht']           : '';
  $wd         = isset($_POST['Wd'])           ? $_POST['Wd']           : '';
  $os         = isset($_POST['Os'])           ? $_POST['Os']           : '';
  $ua         = isset($_POST['Ua'])           ? $_POST['Ua']           : '';
  $lang       = isset($_POST['Lang'])         ? $_POST['Lang']         : '';
  $langs      = isset($_POST['Langs'])        ? $_POST['Langs']        : '';
  $dnt        = isset($_POST['Dnt'])          ? $_POST['Dnt']          : '';
  $cookie_en  = isset($_POST['CookieEn'])     ? $_POST['CookieEn']     : '';
  $color_dep  = isset($_POST['ColorDepth'])   ? $_POST['ColorDepth']   : '';
  $orient     = isset($_POST['Orientation'])  ? $_POST['Orientation']  : '';
  $px_ratio   = isset($_POST['PixelRatio'])   ? $_POST['PixelRatio']   : '';
  $max_touch  = isset($_POST['MaxTouch'])     ? $_POST['MaxTouch']     : '';
  $touch_ev   = isset($_POST['TouchEvent'])   ? $_POST['TouchEvent']   : '';
  $tz_name    = isset($_POST['TzName'])       ? $_POST['TzName']       : '';
  $tz_offset  = isset($_POST['TzOffset'])     ? $_POST['TzOffset']     : '';
  $conn_type  = isset($_POST['ConnType'])     ? $_POST['ConnType']     : '';
  $downlink   = isset($_POST['Downlink'])     ? $_POST['Downlink']     : '';
  $rtt        = isset($_POST['Rtt'])          ? $_POST['Rtt']          : '';
  $bat_level  = isset($_POST['BatLevel'])     ? $_POST['BatLevel']     : '';
  $bat_chg    = isset($_POST['BatCharging'])  ? $_POST['BatCharging']  : '';
  $canvas_fp  = isset($_POST['CanvasFP'])     ? $_POST['CanvasFP']     : '';
  $local_ip   = isset($_POST['LocalIP'])      ? $_POST['LocalIP']      : '';

  /* ── New v3.1 fields ── */
  $audio_fp    = isset($_POST['AudioFP'])     ? $_POST['AudioFP']      : '';
  $dev_tools   = isset($_POST['DevTools'])    ? $_POST['DevTools']     : '';
  $color_gamut = isset($_POST['ColorGamut'])  ? $_POST['ColorGamut']   : '';
  $hdr         = isset($_POST['Hdr'])         ? $_POST['Hdr']          : '';
  $dark_mode   = isset($_POST['DarkMode'])    ? $_POST['DarkMode']     : '';
  $pdf_viewer  = isset($_POST['PdfViewer'])   ? $_POST['PdfViewer']    : '';
  $scr_avail   = isset($_POST['ScreenAvail']) ? $_POST['ScreenAvail']  : '';

  /* ── IP resolution — full chain: CF → X-Forwarded-For → REMOTE_ADDR ── */
  function getUserIP() {
    // Cloudflare real IP
    if (!empty($_SERVER['HTTP_CF_CONNECTING_IP']) &&
        filter_var($_SERVER['HTTP_CF_CONNECTING_IP'], FILTER_VALIDATE_IP)) {
      return $_SERVER['HTTP_CF_CONNECTING_IP'];
    }
    // X-Forwarded-For chain — take first public IP in the list
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
      foreach (array_map('trim', explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])) as $ip) {
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
          return $ip;
        }
      }
    }
    // True-Client-IP (Akamai / some CDNs)
    if (!empty($_SERVER['HTTP_TRUE_CLIENT_IP']) &&
        filter_var($_SERVER['HTTP_TRUE_CLIENT_IP'], FILTER_VALIDATE_IP)) {
      return $_SERVER['HTTP_TRUE_CLIENT_IP'];
    }
    return $_SERVER['REMOTE_ADDR'];
  }

  /* ── Raw HTTP header dump (excludes cookie for privacy) ── */
  function getRawHeaders() {
    $out = [];
    $interesting = [
      'HTTP_ACCEPT', 'HTTP_ACCEPT_ENCODING', 'HTTP_ACCEPT_LANGUAGE',
      'HTTP_CACHE_CONTROL', 'HTTP_CONNECTION', 'HTTP_HOST',
      'HTTP_UPGRADE_INSECURE_REQUESTS', 'HTTP_SEC_FETCH_SITE',
      'HTTP_SEC_FETCH_MODE', 'HTTP_SEC_FETCH_DEST', 'HTTP_SEC_CH_UA',
      'HTTP_SEC_CH_UA_MOBILE', 'HTTP_SEC_CH_UA_PLATFORM',
      'HTTP_CF_IPCOUNTRY', 'HTTP_CF_RAY', 'HTTP_X_REAL_IP',
    ];
    foreach ($interesting as $key) {
      if (!empty($_SERVER[$key])) {
        $label = strtolower(str_replace(['HTTP_', '_'], ['', '-'], $key));
        $out[$label] = $_SERVER[$key];
      }
    }
    return $out;
  }

  $ip         = getUserIP();
  $referer    = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'Direct';
  $cf_country = isset($_SERVER['HTTP_CF_IPCOUNTRY']) ? $_SERVER['HTTP_CF_IPCOUNTRY'] : '';
  $accept_lang= isset($_SERVER['HTTP_ACCEPT_LANGUAGE']) ? $_SERVER['HTTP_ACCEPT_LANGUAGE'] : '';
  $sec_ch_ua  = isset($_SERVER['HTTP_SEC_CH_UA']) ? $_SERVER['HTTP_SEC_CH_UA'] : '';
  $raw_headers= getRawHeaders();

  $data = array(
    'session_id'   => $session_id,
    'timestamp'    => $timestamp,
    'platform'     => $ptf,
    'browser'      => $brw,
    'user_agent'   => $ua,
    'cores'        => $cc,
    'ram'          => $ram,
    'vendor'       => $ven,
    'render'       => $ren,
    'ip'           => $ip,
    'local_ip'     => $local_ip,
    'ht'           => $ht,
    'wd'           => $wd,
    'os'           => $os,
    'language'     => $lang,
    'languages'    => $langs,
    'dnt'          => $dnt,
    'cookies'      => $cookie_en,
    'color_depth'  => $color_dep,
    'orientation'  => $orient,
    'pixel_ratio'  => $px_ratio,
    'max_touch'    => $max_touch,
    'touch_event'  => $touch_ev,
    'tz_name'      => $tz_name,
    'tz_offset'    => $tz_offset,
    'conn_type'    => $conn_type,
    'downlink'     => $downlink,
    'rtt'          => $rtt,
    'bat_level'    => $bat_level,
    'bat_charging' => $bat_chg,
    'canvas_fp'    => $canvas_fp,
    'referer'      => $referer,
    /* ── v3.1 additions ── */
    'audio_fp'     => $audio_fp,
    'dev_tools'    => $dev_tools,
    'color_gamut'  => $color_gamut,
    'hdr'          => $hdr,
    'dark_mode'    => $dark_mode,
    'pdf_viewer'   => $pdf_viewer,
    'screen_avail' => $scr_avail,
    'cf_country'   => $cf_country,
    'accept_lang'  => $accept_lang,
    'sec_ch_ua'    => $sec_ch_ua,
    'raw_headers'  => $raw_headers,
  );

  $json_data = json_encode($data);

  /* ── Session-keyed file: no concurrent clobber ── */
  $fname = '../../logs/info_' . $session_id . '.txt';
  $f = fopen($fname, 'w+');
  fwrite($f, $json_data);
  fclose($f);

  /* Keep legacy path in sync for any external tooling */
  $f2 = fopen('../../logs/info.txt', 'w+');
  fwrite($f2, $json_data);
  fclose($f2);
}
?>
