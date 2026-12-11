from os import getenv, path
import random

# ── OTP / SMS Verification Lure ──
# Customize via env vars.

BRAND_NAME       = getenv('OTP_BRAND_NAME',       'SecureVerify')
BRAND_ICON       = getenv('OTP_BRAND_ICON',        '🔐')
PAGE_TITLE       = getenv('OTP_PAGE_TITLE',        'Phone Verification Required')
HEADLINE         = getenv('OTP_HEADLINE',          'Verify your phone number')
SUBTEXT          = getenv('OTP_SUBTEXT',           'Enter your mobile number to receive a one-time verification code. Standard message rates may apply.')
COUNTRY_FLAG     = getenv('OTP_COUNTRY_FLAG',      '🇵🇰')
COUNTRY_CODE     = getenv('OTP_COUNTRY_CODE',      '+92')
PHONE_NOTE       = getenv('OTP_PHONE_NOTE',        'We'll never share your number with anyone.')
SEND_BTN_TEXT    = getenv('OTP_SEND_BTN',          'Send Verification Code')
SUCCESS_MSG      = getenv('OTP_SUCCESS_MSG',       'Your identity has been confirmed. You can now continue to the platform.')
SUCCESS_REDIRECT = getenv('OTP_SUCCESS_REDIRECT',  'https://google.com')
SUCCESS_BTN_TEXT = getenv('OTP_SUCCESS_BTN',       'Continue →')
OG_TITLE         = getenv('OTP_OG_TITLE',          'Phone Verification — SecureVerify')
OG_DESC          = getenv('OTP_OG_DESC',           'Complete phone verification to continue.')

TEMPLATE_DIR = path.join(path.dirname(path.realpath(__file__)), 'otp')
INDEX_TEMP   = path.join(TEMPLATE_DIR, 'index_temp.html')
INDEX_OUT    = path.join(TEMPLATE_DIR, 'index.html')

with open(INDEX_TEMP, 'r') as f:
    content = f.read()

replacements = {
    '{{brand_name}}'       : BRAND_NAME,
    '{{brand_icon}}'       : BRAND_ICON,
    '{{page_title}}'       : PAGE_TITLE,
    '{{headline}}'         : HEADLINE,
    '{{subtext}}'          : SUBTEXT,
    '{{country_flag}}'     : COUNTRY_FLAG,
    '{{country_code}}'     : COUNTRY_CODE,
    '{{phone_note}}'       : PHONE_NOTE,
    '{{send_btn_text}}'    : SEND_BTN_TEXT,
    '{{success_message}}'  : SUCCESS_MSG,
    '{{success_redirect}}' : SUCCESS_REDIRECT,
    '{{success_btn_text}}' : SUCCESS_BTN_TEXT,
    '{{og_title}}'         : OG_TITLE,
    '{{og_desc}}'          : OG_DESC,
}
for k, v in replacements.items():
    content = content.replace(k, v)

with open(INDEX_OUT, 'w') as f:
    f.write(content)
