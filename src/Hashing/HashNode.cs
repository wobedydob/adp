namespace Adp.Hashing;

public class HashNode
{
    public string Key { get; }
    public string Value { get; set; }
    public HashNode? Next { get; set; }

    public HashNode(string key, string value, HashNode? next)
    {
        this.Key = key;
        this.Value = value;
        this.Next = next;
    }
}
