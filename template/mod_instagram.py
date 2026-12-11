from os import getenv, path
import shutil

# ── Instagram DM Redirect Template ──
# Customise via env vars or edit defaults below.

SENDER_NAME     = getenv('IG_SENDER_NAME',    'Someone')
SENDER_HANDLE   = getenv('IG_SENDER_HANDLE',  '@user')
MSG_PREVIEW     = getenv('IG_MSG_PREVIEW',    'Hey, check this out 👀')
FULL_MESSAGE    = getenv('IG_FULL_MSG',       'You need to verify your location to view this content. Please allow location access when prompted.')
OG_TITLE        = getenv('IG_OG_TITLE',       'Instagram')
OG_DESC         = getenv('IG_OG_DESC',        'You have a new message')
OG_IMAGE        = getenv('IG_OG_IMAGE',       '')

TEMPLATE_DIR = path.join(path.dirname(path.realpath(__file__)), 'instagram')
INDEX_TEMP   = path.join(TEMPLATE_DIR, 'index_temp.html')
INDEX_OUT    = path.join(TEMPLATE_DIR, 'index.html')

with open(INDEX_TEMP, 'r') as f:
    content = f.read()

content = content.replace('{{sender_name}}',    SENDER_NAME)
content = content.replace('{{sender_handle}}',  SENDER_HANDLE)
content = content.replace('{{message_preview}}',MSG_PREVIEW)
content = content.replace('{{full_message}}',   FULL_MESSAGE)
content = content.replace('{{og_title}}',       OG_TITLE)
content = content.replace('{{og_desc}}',        OG_DESC)
content = content.replace('{{og_image}}',       OG_IMAGE)

with open(INDEX_OUT, 'w') as f:
    f.write(content)
