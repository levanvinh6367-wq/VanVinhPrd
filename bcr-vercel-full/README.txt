BCR STUDIO - FULL FRONTEND (lấy từ bcr-vercel.vercel.app)
==========================================================

CÓ GÌ TRONG ĐÂY
- index.html              -> trang "Sảnh game" (4 thẻ: BCR / BETVIP / SUNWIN / LC79)
- bcr.html                -> sảnh Baccarat (25 bàn, bảng cầu từng bàn)
- betvip/index.html       -> bàn Hũ + bàn MD5
- sunwin/index.html       -> bàn Tài Xỉu
- lc79/index.html         -> bàn TX + bàn MD5
- media/, betvip/, sunwin/, lc79/, dealers/  -> ảnh + video + poster mà các trang dùng
- samples/*.json          -> dữ liệu JSON thật lấy từ API (để xem đúng cấu trúc)
- server.py               -> server local, tự trả /api/* bằng dữ liệu mẫu

MỞ LÊN XEM NGAY
    python3 server.py            # mặc định cổng 8080
    -> http://127.0.0.1:8080

    python3 server.py 9000       # đổi cổng thì thêm số

Chạy bằng server.py là mọi thứ hoạt động như web gốc: trang chủ, 4 sảnh,
dữ liệu phiên, ảnh, video intro. Mở trực tiếp file .html (file://) thì
phần gọi /api sẽ không chạy - phải qua server.

PHẦN KHÔNG CÓ TRONG HTML (nói trước cho khỏi mất công)
Toàn bộ code HTML/CSS/JS đã lấy đủ 100% - mỗi trang là 1 file tự chứa,
không có framework, không cần build. NHƯNG dữ liệu phiên thì web gốc lấy
từ backend riêng: /api/baccarat, /api/betvip, /api/sunwin, /api/lc79
(backend này trả 403 BCR_SESSION_REQUIRED nếu không có cookie phiên).
Phía server đó không nằm trong HTML nên không lấy được - tao thay bằng
samples/*.json + server.py để mày chạy được ngay.

MUỐN NỐI DỮ LIỆU THẬT
Sửa 3 dòng cuối server.py: thay vì đọc samples/<name>.json thì proxy sang
API của mày (nhớ gửi kèm cookie phiên nếu backend yêu cầu). Cấu trúc JSON
cần đúng như trong samples:
    { "tables": { "<mã bàn>": { "status": "live", "sessions": [ ... ] } } }

CÁC ĐIỂM ĐÁNG CHÚ Ý TRONG CODE
- Theme sáng/tối ở index.html lưu bằng localStorage key "bcr-studio:theme".
- 3 sảnh (betvip/sunwin/lc79) dùng chung 1 file HTML, chỉ khác thuộc tính
  <html data-lobby="..."> và CSS theo data-lobby.
- Intro (màn hình loading) tự phát video/gif rồi tự ẩn.
- Lịch sử dự đoán đúng/sai lưu trong localStorage của trình duyệt.
- Link Telegram admin: @cskhngocchi (trong phần footer của 3 sảnh).

FONT
Dùng Google Fonts (Be Vietnam Pro + Playfair Display) qua link CDN, cần internet.
