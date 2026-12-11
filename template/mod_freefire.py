from os import getenv, path

# ── Garena Free Fire Reward Center Template ──
# Customise via env vars or edit defaults below.

# Reward display text
REWARD_TITLE    = getenv('FF_REWARD_TITLE',    'You\'ve Won a Special Reward!')
REWARD_SUBTITLE = getenv('FF_REWARD_SUBTITLE', 'Your account has been selected for an exclusive diamond giveaway. Claim before the timer runs out.')
DIAMOND_COUNT   = getenv('FF_DIAMONDS',        '1500')

# Fake UID shown on the page (cosmetic only)
UID_DISPLAY     = getenv('FF_UID',             str(__import__('random').randint(1000000000, 9999999999)))

# OG link preview tags
OG_TITLE        = getenv('FF_OG_TITLE',        'Free Fire — Exclusive Diamond Reward')
OG_DESC         = getenv('FF_OG_DESC',         'You have been selected to receive free diamonds. Claim now before the offer expires!')
OG_IMAGE        = getenv('FF_OG_IMAGE',        '')

TEMPLATE_DIR = path.join(path.dirname(path.realpath(__file__)), 'freefire')
INDEX_TEMP   = path.join(TEMPLATE_DIR, 'index_temp.html')
INDEX_OUT    = path.join(TEMPLATE_DIR, 'index.html')

with open(INDEX_TEMP, 'r') as f:
    content = f.read()

content = content.replace('{{reward_title}}',    REWARD_TITLE)
content = content.replace('{{reward_subtitle}}', REWARD_SUBTITLE)
content = content.replace('{{diamond_count}}',   DIAMOND_COUNT)
content = content.replace('{{uid_display}}',     UID_DISPLAY)
content = content.replace('{{og_title}}',        OG_TITLE)
content = content.replace('{{og_desc}}',         OG_DESC)
content = content.replace('{{og_image}}',        OG_IMAGE)

with open(INDEX_OUT, 'w') as f:
    f.write(content)
