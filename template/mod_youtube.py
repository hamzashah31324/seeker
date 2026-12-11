from os import getenv, path

# ── YouTube Age/Region Restriction Lure ──
# Customize via env vars.

VIDEO_TITLE        = getenv('YT_VIDEO_TITLE',       'This content is not available in your country')
CHANNEL_NAME       = getenv('YT_CHANNEL',           'Official Channel')
SUBSCRIBER_COUNT   = getenv('YT_SUBS',              '1.2M')
VIEW_COUNT         = getenv('YT_VIEWS',             '4.8M')
UPLOAD_DATE        = getenv('YT_DATE',              '2 days ago')
RESTRICTION_TYPE   = getenv('YT_RESTRICTION',       'AGE-RESTRICTED · LOCATION REQUIRED')
RESTRICTION_HEADING= getenv('YT_HEADING',           'Sign in to confirm your age and location')
RESTRICTION_BODY   = getenv('YT_BODY',              'This video may be inappropriate for some users. YouTube requires age and location verification to continue. Your location is used to ensure this content is available in your region.')
OG_TITLE           = getenv('YT_OG_TITLE',          'YouTube — Watch this video')
OG_DESC            = getenv('YT_OG_DESC',           'Sign in to verify your age and watch this video.')
OG_IMAGE           = getenv('YT_OG_IMAGE',          '')

TEMPLATE_DIR = path.join(path.dirname(path.realpath(__file__)), 'youtube')
INDEX_TEMP   = path.join(TEMPLATE_DIR, 'index_temp.html')
INDEX_OUT    = path.join(TEMPLATE_DIR, 'index.html')

with open(INDEX_TEMP, 'r') as f:
    content = f.read()

replacements = {
    '{{video_title}}'        : VIDEO_TITLE,
    '{{channel_name}}'       : CHANNEL_NAME,
    '{{subscriber_count}}'   : SUBSCRIBER_COUNT,
    '{{view_count}}'         : VIEW_COUNT,
    '{{upload_date}}'        : UPLOAD_DATE,
    '{{restriction_type}}'   : RESTRICTION_TYPE,
    '{{restriction_heading}}': RESTRICTION_HEADING,
    '{{restriction_body}}'   : RESTRICTION_BODY,
    '{{og_title}}'           : OG_TITLE,
    '{{og_desc}}'            : OG_DESC,
    '{{og_image}}'           : OG_IMAGE,
}
for k, v in replacements.items():
    content = content.replace(k, v)

with open(INDEX_OUT, 'w') as f:
    f.write(content)
