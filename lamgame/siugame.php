<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Đố Vui - Trang Chủ</title>
  <style>
    :root {
      --primary-color: #4e54c8;
      --primary-light: #8f94fb;
      --secondary-color: #ff6b6b;
      --text-color: #333;
      --light-bg: #f9f9f9;
      --card-bg: #ffffff;
      --shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      --transition: all 0.3s ease;
    }
    
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      /* background: linear-gradient(135deg, var(--primary-light), var(--primary-color)); */
      color: var(--text-color);
      margin: 0;
      padding: 0;
      /* min-height: 100vh; */
      /* display: flex; */
      flex-direction: column;
      align-items: center;
      justify-content: center;
    }

    /* .container {
      width: 90%;
      max-width: 1000px;
      margin: 40px auto;
      text-align: center;
    } */

    h1 {

      color: white;
      color: yellowgreen;
      font-size: 2.5rem;
      margin-bottom: 30px;
      text-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
    }

    .games-container {
        margin-left: -108px;
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 30px;
      margin-top: 40px;
    }

    .game-card {
      background-color: var(--card-bg);
      border-radius: 15px;
      box-shadow: var(--shadow);
      overflow: hidden;
      width: 280px;
      transition: var(--transition);
      text-decoration: none;
      color: var(--text-color);
    }

    .game-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
    }

    .game-img {
      height: 160px;
      width: 100%;
      background-size: cover;
      background-position: center;
    }

    .game-info {
      padding: 20px;
    }

    .game-title {
      font-size: 1.4rem;
      margin-bottom: 10px;
      color: var(--primary-color);
    }

    .game-desc {
      font-size: 0.95rem;
      line-height: 1.5;
      color: #666;
      margin-bottom: 20px;
    }

    .game-button {
      display: inline-block;
      background-color: var(--primary-color);
      color: white;
      padding: 10px 25px;
      border-radius: 25px;
      font-weight: 600;
      transition: var(--transition);
      text-decoration: none;
    }

    .game-button:hover {
      background-color: var(--secondary-color);
      transform: scale(1.05);
    }

    .footer {
      margin-top: 60px;
      color: white;
      font-size: 0.9rem;
      opacity: 0.8;
    }

    @media (max-width: 768px) {
      .games-container {
        gap: 20px;
      }
      
      .game-card {
        width: 100%;
        max-width: 350px;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Thư Viện Trò Chơi Vui</h1>
    
    <div class="games-container">
      <!-- Game 1 -->
      <a href="lamgame/doanhinhanh.html" class="game-card">
        <div class="game-img" style="background-image: url('images/doananh.jpg'); 
             /* background-size: contain;  */
             background-repeat: no-repeat; 
             background-position: center; 
             width: 100%; 
             height: 250px;"></div>
        <!-- <div class="game-img" style="background-image: url('../images/doananh.jpg');"></div> -->
        <div class="game-info">
          <h3 class="game-title">Đoán Hình Ảnh</h3>
          <p class="game-desc">Thử thách khả năng quan sát và kiến thức của bạn bằng cách đoán đúng những hình ảnh thú vị!</p>
          <div class="game-button">Chơi Ngay</div>
        </div>
      </a>
      
      <!-- Game 2 -->
      <a href="lamgame/dovuighephinh.html" class="game-card">
        <div class="game-img" style="background-image: url('images/ghep.jpg'); 
             /* background-size: contain;  */
             background-repeat: no-repeat; 
             background-position: center; 
             width: 100%; 
             height: 250px;"></div>
        <!-- <div class="game-img" style="background-image: url('../images/ghep.jpg');"></div> -->
        <div class="game-info">
          <h3 class="game-title">Đố Vui Ghép Hình</h3>
          <p class="game-desc">Thử tài sắp xếp và ghép hoàn chỉnh các mảnh ghép để tạo thành bức tranh hoàn hảo!</p>
          <div class="game-button">Chơi Ngay</div>
        </div>
      </a>
      
      <!-- Game 3 -->
      <a href="lamgame/dovuinhungkvui.html" class="game-card">
        <div class="game-img" style="background-image: url('images/dovui.png'); 
             /* background-size: contain;  */
             background-repeat: no-repeat; 
             background-position: center; 
             width: 100%; 
             height: 250px;"></div>
        <div class="game-info">
          <h3 class="game-title">Đố Vui Những Câu Vui</h3>
          <p class="game-desc">Trả lời câu hỏi kiến thức và đố vui để rèn luyện trí nhớ và trí thông minh!</p>
          <div class="game-button">Chơi Ngay</div>
        </div>
      </a>
      
    
    <div class="footer">
    </div>
  </div>
</body>
</html>