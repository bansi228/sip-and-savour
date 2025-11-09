<!-- backbutton.php -->
<a href="javascript:history.back()" class="back-btn">←</a>

<style>
.back-btn {
  position: fixed;
  top: 25px;
  left: 25px;
  background: linear-gradient(135deg, #b8a0c1ff, #927ea5ff);
  color: white;
  font-size: 28px;
  font-weight: bold;
  text-decoration: none;
  border-radius: 50%;
  width: 55px;
  height: 55px;
  display: flex;
  justify-content: center;
  align-items: center;
  box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
  transition: all 0.3s ease;
  z-index: 9999;
}

.back-btn:hover {
  background: linear-gradient(135deg, #9b7ea5ff, #7b4e91ff);
  transform: scale(1.1);
  box-shadow: 0 8px 18px rgba(0, 0, 0, 0.3);
}
</style>
