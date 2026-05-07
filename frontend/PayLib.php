<?php
/**
 * PayLib - Thư viện hỗ trợ tích hợp VNPay
 * Xử lý việc tạo URL thanh toán và xác thực chữ ký trả về
 */
class PayLib
{
    // Dữ liệu gửi đi (request)
    private $requestData = [];
    // Dữ liệu nhận về (response)
    private $responseData = [];

    // ------------------------ REQUEST DATA ------------------------
    /**
     * Thêm dữ liệu vào request (gửi lên VNPay)
     */
    public function AddRequestData($key, $value)
    {
        if ($value !== null && $value !== '') {
            $this->requestData[$key] = $value;
        }
    }

    /**
     * Tạo URL thanh toán VNPay với chữ ký bảo mật
     * @param string $baseUrl - URL gateway của VNPay
     * @param string $vnp_HashSecret - Secret key để ký
     * @return string - URL đầy đủ để redirect user
     */
    public function CreateRequestUrl($baseUrl, $vnp_HashSecret)
    {
        // Sắp xếp dữ liệu theo key (yêu cầu của VNPay)
        ksort($this->requestData);

        // VNPay không đưa các field chữ ký vào dữ liệu để ký
        $signDataParts = [];
        $queryParts = [];
        foreach ($this->requestData as $key => $value) {
            $encodedKey = urlencode($key);
            $encodedValue = urlencode($value);
            $queryParts[] = $encodedKey . "=" . $encodedValue;

            if ($key !== 'vnp_SecureHashType' && $key !== 'vnp_SecureHash') {
                $signDataParts[] = $encodedKey . "=" . $encodedValue;
            }
        }

        // Tạo query string từ dữ liệu
        $queryString = implode('&', $queryParts);

        // Chuỗi dữ liệu để ký
        $signData = implode('&', $signDataParts);

        // Tạo chữ ký HMAC SHA512
        $vnp_SecureHash = hash_hmac('sha512', $signData, $vnp_HashSecret);

        // Ghép URL cuối cùng: baseUrl + queryString + chữ ký
        $url = $baseUrl . "?" . $queryString . "&vnp_SecureHash=" . $vnp_SecureHash;

        return $url;
    }

    // ------------------------ RESPONSE DATA ------------------------
    /**
     * Thêm dữ liệu từ response (VNPay trả về)
     */
    public function AddResponseData($key, $value)
    {
        if (!empty($value)) {
            $this->responseData[$key] = $value;
        }
    }

    /**
     * Lấy giá trị từ response data
     */
    public function GetResponseData($key)
    {
        return $this->responseData[$key] ?? '';
    }

    /**
     * Tạo chuỗi dữ liệu để xác thực chữ ký
     * @return string - Query string đã sắp xếp
     */
    private function BuildResponseDataString()
    {
        // Loại bỏ các tham số chữ ký (không dùng để xác thực)
        unset($this->responseData['vnp_SecureHashType']);
        unset($this->responseData['vnp_SecureHash']);

        // Sắp xếp dữ liệu theo key
        ksort($this->responseData);

        // Tạo query string
        $query = [];
        foreach ($this->responseData as $key => $value) {
            if (!empty($value)) {
                $query[] = urlencode($key) . "=" . urlencode($value);
            }
        }

        return implode('&', $query);
    }

    /**
     * Xác thực chữ ký từ VNPay
     * @param string $inputHash - Chữ ký nhận được từ VNPay
     * @param string $secretKey - Secret key để xác thực
     * @return bool - true nếu hợp lệ, false nếu không
     */
    public function ValidateSignature($inputHash, $secretKey)
    {
        // Tạo chuỗi dữ liệu để xác thực
        $signData = $this->BuildResponseDataString();
        // Tính toán chữ ký từ dữ liệu
        $computedHash = hash_hmac('sha512', $signData, $secretKey);

        // So sánh chữ ký (không phân biệt hoa thường)
        return strtoupper($computedHash) === strtoupper($inputHash);
    }
}
?>
